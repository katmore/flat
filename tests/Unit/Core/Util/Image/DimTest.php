<?php
namespace flat\test\Unit\Core\Util\Image;
use flat\core\util\image\dim;
use PHPUnit\Framework\TestCase;
class DimTest extends TestCase
{
    private function makeSize($width, $height) { return new dim(['width' => $width, 'height' => $height]); }
    public function testAliasesRatioAndString()
    {
        $d = new dim(['x' => 20, 'y' => 10]);
        $this->assertSame(20, $d->width); $this->assertSame(10, $d->height);
        $this->assertSame(20, $d->w); $this->assertSame(10, $d->h);
        $this->assertSame(2.0, $d->ratio()); $this->assertSame('20x10', (string) $d);
        $d = new dim(['w' => '30', 'h' => '15']);
        $this->assertSame(30, $d->width); $this->assertSame(15, $d->height);
        $this->assertSame(1.0, (new dim)->ratio());
    }
    public function testScalingMaintainsRatioAndReturnsOriginalWhenUnnecessary()
    {
        $small = $this->makeSize(20, 10); $min = $this->makeSize(40, 40); $max = $this->makeSize(100, 100);
        $this->assertSame('80x40', (string) dim::scale_up($small, $min));
        $this->assertSame($small, dim::scale_down($small, $max));
        $large = $this->makeSize(200, 100);
        $this->assertSame('100x50', (string) dim::scale_down($large, $max));
        $this->assertSame($large, dim::scale_up($large, $min));
        $this->assertSame('100x50', (string) dim::scale_dim($large, $min, $max));
    }
    public function testInstanceScalingModes()
    {
        $d = $this->makeSize(20, 10); $d->scale($this->makeSize(40, 40));
        $this->assertSame('80x40', (string) $d);
        $d->scale(null, $this->makeSize(20, 20)); $this->assertSame('20x10', (string) $d);
        $d->scale($this->makeSize(40, 40), $this->makeSize(100, 100)); $this->assertSame('80x40', (string) $d);
        $d->scale(); $this->assertSame('80x40', (string) $d);
    }
    public function testExactMaximumDimensionsKeepTheOriginalObject()
    {
        $max = $this->makeSize(100, 100);
        foreach ([[100, 50], [50, 100], [100, 100]] as [$width, $height]) {
            $image = $this->makeSize($width, $height);
            $this->assertSame($image, dim::scale_down($image, $max));
        }
    }
    /** @dataProvider invalidSizes */
    public function testInvalidSizes($value, $message)
    {
        $this->expectException(\flat\core\util\image\exception\bad_dim::class);
        $this->expectExceptionMessage($message);
        $this->makeSize($value, 10);
    }
    public static function invalidSizes() { return [['not numeric','bad dimension specified: width must be numeric.'], [-1,'bad dimension specified: width must evaluate to an integer 0 or greater.']]; }
}
