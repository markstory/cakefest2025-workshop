import { defineConfig } from 'vite'
import path from 'path';
import tailwindcss from '@tailwindcss/vite'

const projectRootDir = path.resolve(__dirname);

export default defineConfig({
    root: '.',
    plugins: [
        tailwindcss(),
    ],
    build: {
        emptyOutDir: false,
        outDir: './webroot/',

        // make a manifest and source maps.
        manifest: true,
        sourcemap: true,

        rollupOptions: {
          // Use a custom non-html entry point
          input: path.resolve(projectRootDir, './resources/js/app.ts'),
        },
    },
    resolve: {
        alias: [
            {
              find: 'app',
              replacement: path.resolve(projectRootDir, './resources/js'),
            },
        ],
    },
    esbuild: {},
    optimizeDeps: {
        include: [],
    },
    server: {
        watch: {
            ignored: ['**/vendor/**'],
        },
    },
})
