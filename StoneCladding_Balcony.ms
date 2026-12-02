/*
  StoneCladding_Balcony.ms   (3ds Max 2022 + V-Ray)
  يبني خامة VRayMtl "Stone_Ext" ويطبّقها على الوجوه الخارجية فقط للجدران المحددة.
  - الوجه الخارجي يأخذ Material ID = 2 (الحجر)، وباقي الوجوه تفضل ID = 1 (الخامة القديمة).
  - لا يلمس أي Object غير المحدد (اختاري الجدران بس، مش الرخام العلوي).
  - بيعمل نسخة احتياطية من المشهد قبل أي تعديل (ملف _backup_ جنب الملف الأصلي).
*/

global gStoneRO
try (destroyDialog gStoneRO) catch ()

rollout gStoneRO "Stone Cladding - Balcony" width:330
(
	local defaultTex = @"H:\Edges library\stone_texture_EDGES.jpg"

	edittext edTex "Texture:" text:defaultTex fieldWidth:215 across:2
	button btnBrowse "..." width:28 align:#right
	group "Stone size (cm)" (
		spinner spImgW "Image width (cm):"  range:[10,500,60]  type:#float fieldWidth:55
		spinner spImgH "Image height (cm):" range:[10,500,36]  type:#float fieldWidth:55
	)
	label lblHint "(الصورة فيها ~3 مداميك، كل حجر ~12 سم ارتفاع × 20 سم عرض)" align:#left
	group "Material" (
		spinner spBump "Bump amount:" range:[0,100,30] type:#float fieldWidth:55
		checkbox cbDisp "Add VRayDisplacementMod (قد يبطّئ الريندر)" checked:false
		spinner spDisp "Displacement (cm):" range:[0.1,5,0.7] type:#float fieldWidth:55
	)
	group "Which faces = exterior" (
		radiobuttons rbMode labels:#("Use my current face selection (Poly sub-object)", "Auto: horizontal faces pointing away from a center point") default:2 columns:1
		spinner spTilt "Max tilt from vertical (deg):" range:[1,60,20] type:#float fieldWidth:45
	)
	button btnPick "Select 'fence' + 'Color:003' by name" width:300
	checkbox cbBackup "Save backup of the scene first" checked:true
	button btnApply "Apply to selected objects" width:300 height:30

	on btnBrowse pressed do (
		local f = getOpenFileName caption:"Choose stone texture" types:"Images|*.jpg;*.jpeg;*.png;*.tif;*.bmp|All|*.*"
		if f != undefined do edTex.text = f
	)

	on btnPick pressed do (
		local found = for o in objects where (o.name == "fence" or o.name == "Color:003") collect o
		if found.count == 0 then messageBox "ملقتش Objects بالاسم fence أو Color:003. اختاريهم يدوي." title:"Stone"
		else (select found; format "Selected: %\n" (for o in found collect o.name))
	)

	fn doBackup =
	(
		if maxFileName == "" then (messageBox "المشهد لسه مش محفوظ. احفظيه الأول (File > Save As) وبعدين شغلي السكريبت." title:"Backup"; return false)
		local d = getLocalTime()
		local stamp =(d[1] as string) + (if d[2] < 10 then "0" else "") + (d[2] as string) + (if d[4] < 10 then "0" else "") + (d[4] as string) + "_" + (if d[5] < 10 then "0" else "") + (d[5] as string) + (if d[6] < 10 then "0" else "") + (d[6] as string)
		local base = getFilenameFile maxFileName
		local bak = maxFilePath + base + "_backup_" + stamp + ".max"
		saveMaxFile bak useNewFile:false quiet:true
		format "Backup saved: %\n" bak
		true
	)

	fn makeStoneMat texPath bumpAmt =
	(
		local bmp = BitmapTexture filename:texPath name:"Stone_Ext_Diffuse"
		bmp.coords.U_Tiling = 1.0
		bmp.coords.V_Tiling = 1.0
		local m = VRayMtl name:"Stone_Ext"
		m.texmap_diffuse = bmp
		try (m.texmap_bump = bmp; m.texmap_bump_multiplier = bumpAmt) catch (format "bump set failed\n")
		try (m.reflection = color 25 25 25; m.reflection_glossiness = 0.55; m.reflection_subdivs = 16) catch ()
		m
	)

	-- هل الوجه خارجي؟
	fn isExteriorFace obj f refPt tiltDeg =
	(
		local n = (polyop.getFaceNormal obj f) * (obj.transform.rotation as matrix3)
		n = normalize n
		-- مش وش علوي ولا سفلي
		if (abs n.z) > (sin tiltDeg) then return false
		local c = (polyop.getFaceCenter obj f) * obj.transform
		local dv = [c.x - refPt.x, c.y - refPt.y, 0]
		if (length dv) < 0.0001 then return false
		(dot (normalize [n.x, n.y, 0]) (normalize dv)) > 0
	)

	on btnApply pressed do
	(
		local sel = for o in selection where (superclassof o == GeometryClass) collect o
		if sel.count == 0 do (messageBox "اختاري الجدران الأول (Geometry)." title:"Stone"; return())
		local texPath = edTex.text
		if not (doesFileExist texPath) do
		(
			local f = getOpenFileName caption:"Texture not found - choose stone_texture_EDGES.jpg" types:"Images|*.jpg;*.jpeg;*.png;*.tif;*.bmp|All|*.*"
			if f == undefined do return()
			texPath = f
			edTex.text = f
		)
		if cbBackup.checked do (if not (doBackup()) do return())

		local cm = units.decodeValue "1.0cm"
		local imgW = spImgW.value * cm
		local imgH = spImgH.value * cm
		local nTotal = 0

		undo "Stone Cladding" on
		(
			local stoneMat = makeStoneMat texPath spBump.value
			-- نقطة مرجع: مركز الـ bounding box لكل المحدد
			local bbMin = [1e9,1e9,1e9]; local bbMax = [-1e9,-1e9,-1e9]
			for o in sel do (
				bbMin.x = amin bbMin.x o.min.x; bbMin.y = amin bbMin.y o.min.y; bbMin.z = amin bbMin.z o.min.z
				bbMax.x = amax bbMax.x o.max.x; bbMax.y = amax bbMax.y o.max.y; bbMax.z = amax bbMax.z o.max.z
			)
			local refPt = (bbMin + bbMax) / 2.0

			for obj in sel do
			(
				-- نحفظ الاختيار الحالي للأوجه لو الـ object بالفعل Editable Poly
				local keepSel = #{}
				if rbMode.state == 1 and (classof obj == Editable_Poly) do keepSel = polyop.getFaceSelection obj
				if classof obj != Editable_Poly do convertToPoly obj
				local nf = polyop.getNumFaces obj

				-- خامة قديمة
				local oldMat = obj.material
				if oldMat == undefined do (oldMat = VRayMtl name:"Wall_Base"; oldMat.diffuse = obj.wirecolor)

				-- نحدد الأوجه الخارجية
				local ext = #{}
				if rbMode.state == 1 then ext = keepSel
				else for f = 1 to nf where (isExteriorFace obj f refPt spTilt.value) do append ext f
				if ext.numberSet == 0 do (format "% : no exterior faces found - skipped\n" obj.name; continue)

				-- Multi/Sub
				local multi
				if classof oldMat == MultiMaterial then (multi = oldMat; if multi.numsubs < 2 do multi.numsubs = 2)
				else (
					multi = MultiMaterial name:(obj.name + "_Stone_Multi") numsubs:2
					multi.materialList[1] = oldMat
					-- كل الوجوه ID=1
					for f = 1 to nf do polyop.setFaceMatID obj f 1
				)
				multi.materialList[2] = stoneMat
				multi.names[2] = "Stone_Ext"
				for f in ext do polyop.setFaceMatID obj f 2
				obj.material = multi
				nTotal += ext.numberSet

				-- Box UVW على أوجه الحجر فقط (باقي الأوجه UVs بتاعتها زي ما هي)
				-- حجم الـ gizmo = حجم الصورة الحقيقي، ومحاذي لمحاور العالم
				local gizmoTM = (scaleMatrix [imgW, imgW, imgH]) * (inverse (obj.transform.rotation as matrix3))
				try (polyop.applyUVWMap obj #box tm:gizmoTM faces:ext channel:1)
				catch (format "applyUVWMap failed on %: %\n" obj.name (getCurrentException()))
				if cbDisp.checked do
				(
					try (
						local dm = VRayDisplacementMod name:"Stone_Displace"
						dm.texmap = stoneMat.texmap_diffuse
						dm.amount = spDisp.value * cm
						dm.shift = 0
						dm.type = 0 -- 2D mapping
						addModifier obj dm
					) catch (format "displacement failed: %\n" (getCurrentException()))
				)
			)
		)
		format "Done. % exterior faces assigned ID 2 (Stone_Ext).\n" nTotal
		messageBox ("تم. عدد الأوجه اللي اتحط عليها حجر: " + (nTotal as string) + "\nجربي Render سريع (Quick) وراجعي الاتجاه والحجم.") title:"Stone Cladding"
	)
)

createDialog gStoneRO
