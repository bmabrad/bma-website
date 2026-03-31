import sharp from 'sharp';
import { readFileSync } from 'fs';
import { resolve, dirname } from 'path';
import { fileURLToPath } from 'url';

const __dirname = dirname(fileURLToPath(import.meta.url));
const svgPath = resolve(__dirname, '../public/favicon.svg');
const svg = readFileSync(svgPath);
const outputDir = resolve(__dirname, '../public');

async function generate() {
    await sharp(svg).resize(16, 16).png().toFile(`${outputDir}/favicon-16x16.png`);
    console.log('Created favicon-16x16.png');

    await sharp(svg).resize(32, 32).png().toFile(`${outputDir}/favicon-32x32.png`);
    console.log('Created favicon-32x32.png');

    await sharp(svg).resize(180, 180).png().toFile(`${outputDir}/apple-touch-icon.png`);
    console.log('Created apple-touch-icon.png');

    await sharp(svg).resize(32, 32).png().toFile(`${outputDir}/favicon.ico`);
    console.log('Created favicon.ico');

    console.log('All favicons generated.');
}

generate().catch(console.error);
