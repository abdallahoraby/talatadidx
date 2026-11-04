// node qa-review/pixel/multi.js <key> [<key> ...]: prints one read-only use_figma
// script that runs the text check on several frames of page 7:94 at once,
// using the thinned runs (thin.js) with text cut to 28 characters.
const { execFileSync } = require('child_process'), fs = require('fs'), path = require('path');
const frames = JSON.parse(fs.readFileSync(path.join(__dirname, 'frames.json'), 'utf8'));
const data = {};
for (const k of process.argv.slice(2)) {
	const line = execFileSync('node', [path.join(__dirname, 'thin.js'), k], { encoding: 'utf8' });
	data[frames[k]] = JSON.parse(line.slice(line.indexOf('['))).map(r => [r[0].slice(0, 28), ...r.slice(1, 9)]);
}
const body = fs.readFileSync(path.join(__dirname, 'multi.tpl.js'), 'utf8');
process.stdout.write('const DATA = ' + JSON.stringify(data) + ';\n' + body);
