<?php
require __DIR__ . '/../src/upload/system/library/smart_metatags/resolver.php';
function check($expected, $actual, $message) {
    if ($expected !== $actual) {
        fwrite(STDERR, "FAIL: " . $message . "\nExpected: " . var_export($expected, true) . "\nActual: " . var_export($actual, true) . "\n");
        exit(1);
    }
}
$resolver = new SmartMetatagsResolver();
$record = array('name' => 'Дрель', 'meta_title' => '', 'meta_description' => '');
$result = $resolver->apply($record, '{h1} — купить', '{h1} — описание');
check('Дрель — купить', $result['meta_title'], 'title from name');
check('Дрель — описание', $result['meta_description'], 'description from name');
check('', $record['meta_title'], 'original record unchanged');
$result = $resolver->apply(array('name'=>'Дрель','meta_h1'=>'Аккумуляторная дрель','meta_title'=>'Ручной','meta_description'=>''), '{h1} — купить', '{h1}: {name}');
check('Ручной', $result['meta_title'], 'manual title preserved');
check('Аккумуляторная дрель: Дрель', $result['meta_description'], 'meta_h1 and name');
$result = $resolver->apply(array('name'=>'Категория','meta_h1'=>'  ','meta_title'=>'  ','meta_description'=>'Ручной'), '{h1} — каталог', '{h1}');
check('Категория — каталог', $result['meta_title'], 'whitespace treated as empty');
check('Ручной', $result['meta_description'], 'manual description preserved');
$result = $resolver->apply(array('name'=>'', 'meta_title'=>'', 'meta_description'=>''), '{h1}', '{h1}');
check('', $result['meta_title'], 'empty name does not generate');
$result = $resolver->apply(array('name'=>'Товар', 'meta_title'=>'', 'meta_description'=>''), '', '');
check('', $result['meta_title'], 'empty mask does not generate');
echo "OK: 9 resolver assertions passed\n";
