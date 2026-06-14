import fs from 'node:fs/promises';
import path from 'node:path';

const root = process.cwd();
const publicDir = path.join(root, 'public');
const distDir = path.join(root, 'dist');
const bladePath = path.join(root, 'resources', 'views', 'welcome.blade.php');
const manifestPath = path.join(publicDir, 'build', 'manifest.json');

async function copyPublicFiles(source, destination) {
    await fs.mkdir(destination, { recursive: true });
    const entries = await fs.readdir(source, { withFileTypes: true });

    for (const entry of entries) {
        if (['index.php', 'hot', 'storage'].includes(entry.name)) {
            continue;
        }

        const sourcePath = path.join(source, entry.name);
        const destinationPath = path.join(destination, entry.name);

        if (entry.isDirectory()) {
            await copyPublicFiles(sourcePath, destinationPath);
            continue;
        }

        await fs.copyFile(sourcePath, destinationPath);
    }
}

function renderViteTags(manifest) {
    const cssEntry = manifest['resources/css/app.css'];
    const jsEntry = manifest['resources/js/app.js'];

    if (!cssEntry?.file || !jsEntry?.file) {
        throw new Error('Missing Vite app entries in public/build/manifest.json.');
    }

    return [
        `<link rel="stylesheet" href="/build/${cssEntry.file}">`,
        `<script type="module" src="/build/${jsEntry.file}"></script>`,
    ].join('\n    ');
}

async function exportStaticPortfolio() {
    const manifest = JSON.parse(await fs.readFile(manifestPath, 'utf8'));
    let html = await fs.readFile(bladePath, 'utf8');

    html = html
        .replace(/<html lang="\{\{[^"]+\}\}">/, '<html lang="en">')
        .replace(/@vite\(\['resources\/css\/app\.css', 'resources\/js\/app\.js'\]\)/, renderViteTags(manifest))
        .replace(/\{\{\s*asset\(['"]([^'"]+)['"]\)\s*\}\}/g, '/$1');

    if (html.includes('{{') || html.includes('@vite')) {
        throw new Error('Static export still contains unresolved Blade syntax.');
    }

    await fs.rm(distDir, { recursive: true, force: true });
    await copyPublicFiles(publicDir, distDir);
    await fs.writeFile(path.join(distDir, 'index.html'), html);
}

await exportStaticPortfolio();
