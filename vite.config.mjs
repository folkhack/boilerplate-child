import { defineConfig } from 'vite';
import path from 'node:path';
import { exec } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { viteStaticCopy } from 'vite-plugin-static-copy';
import autoprefixer from 'autoprefixer';

// SASS sourcemap support not present in rolldown/rolldown.
import { sass_sourcemap } from './vite/vite.plugin.sass_sourcemap.mjs';

// No Vite plugin that does image optimization in arbitrary paths
import { image_optimize } from './vite/vite.plugin.image_optimize.mjs';

const theme_root = path.dirname( fileURLToPath( import.meta.url ) );
const parent_theme_root = process.env.BP_PARENT_THEME_ROOT
    ? path.resolve( process.env.BP_PARENT_THEME_ROOT )
    : path.resolve( theme_root, '../boilerplate' );

const sass_load_paths = [
    theme_root,
    path.join( theme_root, 'assets/sass' ),
    path.join( theme_root, 'node_modules' ),
    parent_theme_root,
    path.join( parent_theme_root, 'assets/sass' ),
    path.join( parent_theme_root, 'node_modules' ),
];

// Style entries: single source of truth for both the Rolldown input map and the
// sass-sourcemap plugin. `key` is the Rolldown input name, `out` the emitted path.
const style_entries = [
    { key : 'theme_style',  in : 'assets/sass/theme.scss',  out : 'css/theme.css'  },
    { key : 'admin_style',  in : 'assets/sass/admin.scss',  out : 'css/admin.css'  },
    { key : 'editor_style', in : 'assets/sass/editor.scss', out : 'css/editor.css' },
];

// Environment variables:
//   BP_PARENT_THEME_ROOT=/path/to/boilerplate  override default ../boilerplate parent path
//   BP_INSTALL=false                           skip font/install asset copying (default: true)
//   BP_SOURCEMAP=true                          emit sourcemaps (default: false)
//   BP_BEEP_ON_BUILD_ERROR=true                bell on build error (default: false)
export default defineConfig( ( { mode } ) => {

    const prod            = mode === 'production';
    const include_install = process.env.BP_INSTALL !== 'false';
    const sourcemap       = process.env.BP_SOURCEMAP === 'true';
    const beep_on_error   = process.env.BP_BEEP_ON_BUILD_ERROR === 'true';

    const style_input = Object.fromEntries(
        style_entries.map( ( e ) => [ e.key, path.join( theme_root, e.in ) ] )
    );

    const copy_targets = [
        {
            src    : 'assets/img/*.{jpg,jpeg,png,gif,tiff,webp,svg,avif}',
            dest   : 'img',
            rename : { stripBase : true },
        },
        {
            src    : 'node_modules/bootstrap-icons/font/fonts/*.{woff,woff2}',
            dest   : 'font/bootstrap_icons',
            rename : { stripBase : true },
        },
        {
            src    : 'node_modules/opensans-npm-webfont/fonts/*.{woff,woff2}',
            dest   : 'font/open_sans',
            rename : { stripBase : true },
        },
    ];

    const beep_plugin = {
        name : 'beep-on-error',
        buildEnd( err ) {

            if( ! err || ! beep_on_error ) return;

            if( process.platform === 'darwin' ) {

                exec( 'afplay /System/Library/Sounds/Basso.aiff', () => {} );

            } else if( process.platform === 'linux' ) {

                exec( 'paplay /usr/share/sounds/freedesktop/stereo/dialog-error.oga', () => {} );

            } else if( process.platform === 'win32' ) {

                exec( 'powershell -c [console]::beep(750,300)', () => {} );

            } else {

                process.stderr.write( '\x07' );
            }
        },
    };

    return {
        base      : './',
        publicDir : false,

        resolve : {
            alias : {
                '@parent' : parent_theme_root,
            },
        },

        css : {
            preprocessorOptions : {
                scss : {
                    loadPaths           : sass_load_paths,
                    quietDeps           : true,
                    silenceDeprecations : [ 'import' ],
                },
            },
            postcss : {
                plugins : [
                    autoprefixer( { cascade : false } ),
                ],
            },
        },

        plugins : [
            ...( include_install ? [ viteStaticCopy( { targets : copy_targets } ) ] : [] ),
            ...( include_install ? [ image_optimize( { target_dir : 'dist/img' } ) ] : [] ),
            sass_sourcemap( { entries : style_entries, sourcemap, load_paths : sass_load_paths } ),
            beep_plugin,
        ],

        build : {
            outDir            : 'dist',
            emptyOutDir       : false,
            assetsInlineLimit : 0,
            cssMinify         : prod,
            minify            : prod ? 'terser' : false,
            sourcemap         : sourcemap,

            terserOptions : {
                mangle   : true,
                compress : true,
                format   : { comments : false },
            },

            rolldownOptions : {

                // Font url() references in compiled CSS point at files copied separately
                // by vite-plugin-static-copy into dist/font/. Marking them external stops
                // Vite from trying to resolve them at build time, leaving paths verbatim.
                external : [ /^\.\.\/font\// ],

                input : {
                    theme : path.join( theme_root, 'assets/js/main.js' ),
                    ...style_input,
                },

                output : {
                    entryFileNames : 'js/[name].js',
                    assetFileNames : ( asset_info ) => {

                        if( asset_info.name && asset_info.name.endsWith( '.css' ) ) {

                            if( asset_info.name.includes( 'admin' ) ) {
                                return 'css/admin.css';
                            }

                            if( asset_info.name.includes( 'editor' ) ) {
                                return 'css/editor.css';
                            }

                            return 'css/theme.css';
                        }

                        return 'assets/[name][extname]';
                    },
                },
            },
        },
    };
} );
