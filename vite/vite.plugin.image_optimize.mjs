import path from 'node:path';
import { promises as fs } from 'node:fs';
import sharp from 'sharp';
import { optimize as svgo_optimize } from 'svgo';

const format_kb = ( bytes ) => `${ ( bytes / 1024 ).toFixed( 2 ) } KB`;

//
// Vite "image_optimize" plugin:
//
// Optimizes images in the `target_dir` via svgo and Sharp
//

export function image_optimize({ target_dir }) {

    return {
        name    : 'image-optimize',
        apply   : 'build',
        enforce : 'post',
        async closeBundle() {

            let names;

            try {
                names = await fs.readdir( target_dir );
            } catch {
                return;
            }

            const stats = [];

            for( const name of names ) {

                const file = path.join( target_dir, name );
                const ext  = path.extname( name ).toLowerCase();

                let input;
                input = await fs.readFile( file );

                let output = null;

                if( ext === '.svg' ) {

                    const result = svgo_optimize( input.toString(), { multipass : true } );
                    output = Buffer.from( result.data );

                } else {

                    let pipeline;

                    switch( ext ) {
                        case '.jpg'  :
                        case '.jpeg' : pipeline = sharp( input ).jpeg( { quality : 80 } );   break;
                        case '.png'  : pipeline = sharp( input ).png( { quality : 80 } );    break;
                        case '.webp' : pipeline = sharp( input ).webp();                     break;
                        case '.avif' : pipeline = sharp( input ).avif();                     break;
                        case '.tiff' : pipeline = sharp( input ).tiff();                     break;
                        case '.gif'  : pipeline = sharp( input, { animated : true } ).gif(); break;
                        default      : continue;
                    }

                    output = await pipeline.toBuffer().catch( () => null );
                }

                if( ! output ) {

                    console.warn( '[image-optimize] Image output is null for ' + name );
                    continue;
                }

                if( output.length < input.length ) {

                    await fs.writeFile( file, output );
                    stats.push( { name, before : input.length, after : output.length } );

                } else {

                    stats.push( { name, before : input.length, after : output.length, skipped : true } );
                }
            }

            if( ! stats.length ) {

                console.log( '[image-optimize] nothing to optimize' );
                return;
            }

            let total_before = 0;
            let total_after  = 0;

            for( const s of stats ) {

                if( s.skipped ) {

                    console.log( `[image-optimize] Skipped   - ${ s.name }: ${ format_kb( s.before ) } -> ${ format_kb( s.after ) }` );
                    continue;
                }

                total_before += s.before;
                total_after  += s.after;

                const saved = ( ( 1 - s.after / s.before ) * 100 ).toFixed( 1 );
                console.log( `[image-optimize] Optimized - ${ s.name }: ${ format_kb( s.before ) } -> ${ format_kb( s.after ) } ( -${ saved }% )` );
            }

            const total_saved = ( ( 1 - total_after / total_before ) * 100 ).toFixed( 1 );
            console.log( `[image-optimize] ${ stats.length } file(s): ${ format_kb( total_before ) } -> ${ format_kb( total_after ) } ( -${ total_saved }% )` );
        },
    };
}
