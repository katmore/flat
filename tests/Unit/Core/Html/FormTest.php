<?php
namespace flat\test\Unit\Core\Html;
use PHPUnit\Framework\TestCase;
use flat\core\html\encode\form;
class FormTest extends TestCase
{
    public function testNullFieldsRenderAsEmptyTextAndTextarea()
    {
        $text = form::keyval_to_input(null, null);
        $this->assertStringContainsString('name="" type="text" value=""', $text);
        $this->assertStringContainsString('<textarea name=""></textarea>', form::keyval_to_input(null, null, 'textarea'));
        $this->assertStringContainsString('name="empty" type="text" value=""', form::serialize(['nested'=>['empty'=>null]]));
    }
    public function testEveryFormContextEscapesMarkupQuotesAndInvalidUtf8()
    {
        $input = "--><script>alert(\"'\")</script>\xc3(";
        $escaped = '--&gt;&lt;script&gt;alert(&quot;&#039;&quot;)&lt;/script&gt;' . "\xef\xbf\xbd(";
        foreach (['text', 'textarea'] as $type) {
            $html = form::data_to_form([$input=>$input], [$input=>$type]);
            $this->assertStringNotContainsString('<script>', $html);
            $this->assertStringNotContainsString("\xc3(", $html);
            $this->assertStringContainsString('name="'.$escaped.'"', $html);
            $this->assertStringContainsString('input-label">'.$escaped.'</div>', $html);
            $this->assertStringContainsString($type === 'text' ? 'value="'.$escaped.'"' : '>'.$escaped.'</textarea>', $html);
            $this->assertSame(3, substr_count($html, '-->'), 'Only the three form comments may close.');
        }
    }
    public function testTextAndTextareaInputsEscapeNamesAndValues()
    {
        $html = form::keyval_to_input('field"name','<value>&');
        $this->assertStringContainsString('name="field&quot;name"',$html);
        $this->assertStringContainsString('value="&lt;value&gt;&amp;"',$html);
        $this->assertStringContainsString('type="text"',$html);
        $area = form::keyval_to_input('notes','<value>','textarea');
        $this->assertStringContainsString('<textarea name="notes">&lt;value&gt;</textarea>',$area);
        $this->assertStringContainsString('type="text"',form::keyval_to_input('field','value',42));
        $this->assertNull(form::keyval_to_input('field','value','unsupported'));
    }
    public function testNestedFormsApplyNestedTypeMaps()
    {
        $html = form::data_to_form(['top'=>'value', 'nested'=>(object) ['notes'=>'body'], 'more'=>['unmapped'=>'value']], ['nested'=>['notes'=>'textarea'],'top'=>'text']);
        $this->assertStringContainsString('name="top"',$html);
        $this->assertStringContainsString('<textarea name="notes">body</textarea>',$html);
        $this->assertStringContainsString('name="unmapped"',$html);
        $this->assertSame(3,substr_count($html,'<!--START flat/core/html/encode/form::data_to_form-->'));
        $this->assertStringNotContainsString('<input',form::data_to_form(42,[]));
    }
    public function testSerializeReturnsTheConstructedForm()
    {
        $form = form::serialize(['value'=>'text'], ['type_map'=>['value'=>'textarea'],'ignored'=>'option']);
        $this->assertSame(form::data_to_form(['value'=>'text'], ['value'=>'textarea']), $form);
        $this->assertStringContainsString('<textarea name="value">text</textarea>', $form);
    }
    public function testDecodeExplicitlyReportsFeatureNotReady()
    {
        $this->expectException(\flat\core\status\exception\feature_not_ready::class);
        form::unserialize('<input>');
    }
}
