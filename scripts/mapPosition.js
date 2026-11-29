const fs = require('fs');
const { SourceMapConsumer } = require('source-map');

async function map(generatedLine, generatedColumn) {
  const raw = fs.readFileSync('public/build/assets/app-bTrPxf-N.js.map', 'utf8');
  const sm = JSON.parse(raw);
  const consumer = await new SourceMapConsumer(sm);
  const pos = consumer.originalPositionFor({ line: generatedLine, column: generatedColumn });
  console.log('Mapped position:', pos);
  consumer.destroy();
}

const args = process.argv.slice(2);
const line = parseInt(args[0], 10);
const col = parseInt(args[1], 10);
map(line, col).catch(err => { console.error(err); process.exit(1); });
