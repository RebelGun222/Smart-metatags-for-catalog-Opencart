<?php
/** OpenCart event handler smoke test with lightweight doubles. */
define('DIR_SYSTEM', __DIR__ . '/../src/upload/system/');
class Controller {}
class DummyConfig {
    private $items;
    public function __construct($items) { $this->items = $items; }
    public function get($key) { return isset($this->items[$key]) ? $this->items[$key] : null; }
}
class DummyRequest { public $get = array(); }
require __DIR__ . '/../src/upload/catalog/controller/extension/module/smart_metatags.php';
function eventCheck($expected, $actual, $context) {
    if ($expected !== $actual) { fwrite(STDERR, "FAIL " . $context . ": expected " . var_export($expected,true) . ", got " . var_export($actual,true) . "\n"); exit(1); }
}
$mod = new ControllerExtensionModuleSmartMetatags();
$mod->config = new DummyConfig(array(
    'module_smart_metatags_status' => 1,
    'module_smart_metatags_product_title' => '{h1} — title',
    'module_smart_metatags_product_description' => '{name} — description',
    'module_smart_metatags_category_title' => '{h1} — catalog',
    'module_smart_metatags_category_description' => '{h1} — category'
));
$mod->request = new DummyRequest();
$route = 'catalog/product/getProduct';
$args = array(51);
$output = array('name'=>'Товар', 'meta_title'=>'', 'meta_description'=>'');
$mod->request->get = array('route'=>'product/product','product_id'=>51);
$mod->productAfter($route,$args,$output);
eventCheck('Товар — title',$output['meta_title'],'product page gets title');
eventCheck('Товар — description',$output['meta_description'],'product page gets description');
$output = array('name'=>'Другой товар', 'meta_title'=>'', 'meta_description'=>'');
$args = array(52);
$mod->productAfter($route,$args,$output);
eventCheck('',$output['meta_title'],'unrelated product remains untouched');
$mod->request->get = array('route'=>'product/category','path'=>'10_20_30');
$args = array(10);
$output = array('name'=>'Предок', 'meta_title'=>'', 'meta_description'=>'');
$mod->categoryAfter($route,$args,$output);
eventCheck('',$output['meta_title'],'breadcrumb category remains untouched');
$args = array(30);
$output = array('name'=>'Нужная категория', 'meta_title'=>'', 'meta_description'=>'');
$mod->categoryAfter($route,$args,$output);
eventCheck('Нужная категория — catalog',$output['meta_title'],'current category gets title');
$mod->config = new DummyConfig(array('module_smart_metatags_status'=>0));
$output = array('name'=>'Товар', 'meta_title'=>'', 'meta_description'=>'');
$mod->request->get = array('route'=>'product/product','product_id'=>51);
$args = array(51);
$mod->productAfter($route,$args,$output);
eventCheck('',$output['meta_title'],'disabled module leaves data unchanged');
echo "OK: 6 Event assertions passed\n";
