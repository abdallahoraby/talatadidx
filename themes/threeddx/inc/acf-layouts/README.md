# ACF Flexible Content layouts

One file per module group (e.g. `column.php`, `hero.php`). Each file must
return an array of ACF layout definitions — every layout's `name` must follow
the `{group}_{module}` convention (e.g. `column_two-col`) so
`inc/class-flexible-content.php` can route it to
`template-parts/modules/{group}/{module}.php`.

Every layout must also set `'category'` to the group's Title Case display
name (e.g. `'Hero'`, `'Column'`). ACF Pro 6.3+'s "Add Section" picker groups
layouts by category — but **category-grouping requires ACF Pro 6.3+, and
isn't guaranteed to be available**. Confirmed on this project: it doesn't
render, leaving a flat list where two layouts both labeled e.g. `'Carousel'`
are indistinguishable. So `'label'` must always be self-sufficient —
prefix it with the group name: `'{Group}: {Module}'` (e.g.
`'Cards: Carousel'`, `'Testimonial: Carousel'`), never just the module name
alone. Keep `'category'` set anyway (harmless, and correct if the picker
ever does support it), but don't rely on it for disambiguation.

Example `column.php`:

```php
<?php
return array(
	array(
		'key'      => 'layout_column_two_col',
		'name'     => 'column_two-col',
		'label'    => 'Column: Two Column',
		'category' => 'Column',
		'display'  => 'block',
		'sub_fields' => array(
			// ...
		),
	),
);
```

These files are auto-discovered — adding a new group means adding a new file
here, not editing `class-acf-fields.php`.
