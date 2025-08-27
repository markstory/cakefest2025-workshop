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
        lib: {
            entry: ['./resources/js/app.ts'],
            name: 'app',
            formats: ['es'],
            cssFileName: 'app',
        },
        emptyOutDir: true,
        outDir: path.resolve(projectRootDir, './webroot/build/'),

        // make a manifest and source maps.
        manifest: true,
        sourcemap: true,

        rollupOptions: {
          // Use a custom non-html entry point
          // input: path.resolve(projectRootDir, './resources/js/app.ts'),
          onwarn: (entry, next) => {
            // Ignore htmx eval warnings.
            if (entry.loc?.file && /htmx\.esm\.js$/.test(entry.loc.file) && /Use of eval in/.test(entry.message)) {
                return;
            }
            return next(entry);
          },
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
