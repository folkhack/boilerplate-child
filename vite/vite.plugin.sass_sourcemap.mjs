import * as sass from 'sass-embedded';
import postcss from 'postcss';
import autoprefixer from 'autoprefixer';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

// Vite "sass_sourcemap" plugin:
//
// Compiles SCSS style entries with source maps and emits them directly,
// working around Rolldown not yet producing CSS build sourcemaps.
//
// Only runs when the sourcemap feature is enabled. When active it removes
// the style entries from Rolldown's input so Rolldown does not also emit
// mapless copies, then owns their output.
//

// `sourcemap` mirrors build.sourcemap: 'inline' | true | 'hidden' | false.
export function sass_sourcemap( { entries, sourcemap, load_paths = [] } ) {

    const active = sourcemap !== false && sourcemap !== undefined;
    const inline = sourcemap === 'inline';
    const hidden = sourcemap === 'hidden';

    return {

        name  : 'sass-sourcemap',
        apply : 'build',

        config( config ) {

            if( ! active ) return;

            const input = config.build?.rolldownOptions?.input;

            if( input && typeof input === 'object' ) {

                for( const entry of entries ) {
                    delete input[ entry.key ];
                }
            }
        },

        async buildStart() {

            if( ! active ) return;

            for( const entry of entries ) {

                const abs = path.resolve( entry.in );

                const compiled = sass.compile( abs, {
                    loadPaths               : load_paths,
                    sourceMap               : true,
                    sourceMapIncludeSources : true,
                    style                   : 'expanded',
                    quietDeps               : true,
                    silenceDeprecations     : [ 'import' ],
                } );

                // re-run the build when any compiled source changes (watch mode)
                for( const url of compiled.loadedUrls ) {

                    if( url.protocol === 'file:' ) {
                        this.addWatchFile( fileURLToPath( url ) );
                    }
                }

                const map_name = path.basename( entry.out ) + '.map';

                const processed = await postcss( [ autoprefixer( { cascade : false } ) ] )
                    .process( compiled.css, {
                        from : abs,
                        to   : entry.out,
                        map  : {
                            prev           : compiled.sourceMap,
                            inline         : inline,
                            annotation     : hidden ? false : map_name,
                            sourcesContent : true,
                        },
                    } );

                this.emitFile( {
                    type     : 'asset',
                    fileName : entry.out,
                    source   : processed.css,
                } );

                if( ! inline && processed.map ) {

                    this.emitFile( {
                        type     : 'asset',
                        fileName : entry.out + '.map',
                        source   : processed.map.toString(),
                    } );
                }
            }
        },
    };
}
