<?php

namespace Tests\Unit;

use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Compilers\BladeCompiler;
use PHPUnit\Framework\TestCase;

class FigmaBladeCompilationTest extends TestCase
{
    /**
     * Compile complete templates, not only their PHP expressions: adjacent Blade
     * directives and mixed inline/block @php can produce invalid generated PHP.
     * This test requires neither database access nor application bootstrapping.
     */
    public function test_figma_templates_compile_to_valid_php(): void
    {
        $root = dirname(__DIR__, 2);
        $paths = [
            'resources/views/fe/home-figma.blade.php',
            'resources/views/fe/home-without-footer.blade.php',
            'resources/views/fe/home-without-header.blade.php',
            'resources/views/fe/home.blade.php',
            'resources/views/fe/home2.blade.php',
            'resources/views/fe/pages/auth/login.blade.php',
            'resources/views/fe/pages/home.blade.php',
            'resources/views/fe/pages/layanan-publik/kunjungan/index.blade.php',
            'resources/views/fe/pages/presidenpedia/index.blade.php',
            'resources/views/fe/parts/home-figma-dialogs.blade.php',
            'resources/views/fe/parts/home-figma-footer.blade.php',
            'resources/views/fe/parts/home-figma-header.blade.php',
        ];

        foreach ($paths as $path) {
            $compiler = new BladeCompiler(new Filesystem(), sys_get_temp_dir());
            $compiler->withoutComponentTags();
            $compiled = $compiler->compileString(file_get_contents($root.'/'.$path));

            try {
                $tokens = token_get_all($compiled, TOKEN_PARSE);
            } catch (\ParseError $error) {
                $this->fail($path.': '.$error->getMessage());
            }

            $this->assertNotEmpty($tokens, $path);
            $this->assertDoesNotMatchRegularExpression(
                '/@(endif|endforeach|endforelse|endauth|endguest)\b/',
                $compiled,
                $path.' contains an uncompiled Blade control directive.'
            );
        }
    }
}
