<?php
/** Storefront Events adapter for OpenCart 3. */
class ControllerExtensionModuleSmartMetatags extends Controller {
    public function productAfter(&$route, &$args, &$output) {
        if (!$this->config->get('module_smart_metatags_status') || !is_array($output) || !$output) {
            return;
        }
        if (!isset($this->request->get['route']) || $this->request->get['route'] !== 'product/product') {
            return;
        }
        if (!isset($this->request->get['product_id']) || !isset($args[0]) ||
            (int)$args[0] !== (int)$this->request->get['product_id']) {
            return;
        }
        require_once(DIR_SYSTEM . 'library/smart_metatags/resolver.php');
        $resolver = new SmartMetatagsResolver();
        $output = $resolver->apply(
            $output,
            $this->config->get('module_smart_metatags_product_title'),
            $this->config->get('module_smart_metatags_product_description')
        );
    }

    public function categoryAfter(&$route, &$args, &$output) {
        if (!$this->config->get('module_smart_metatags_status') || !is_array($output) || !$output) {
            return;
        }
        if (!isset($this->request->get['route']) || $this->request->get['route'] !== 'product/category') {
            return;
        }
        if (empty($this->request->get['path']) || !isset($args[0])) {
            return;
        }
        $path = explode('_', (string)$this->request->get['path']);
        $currentCategoryId = (int)end($path);
        if (!$currentCategoryId || $currentCategoryId !== (int)$args[0]) {
            return;
        }
        require_once(DIR_SYSTEM . 'library/smart_metatags/resolver.php');
        $resolver = new SmartMetatagsResolver();
        $output = $resolver->apply(
            $output,
            $this->config->get('module_smart_metatags_category_title'),
            $this->config->get('module_smart_metatags_category_description')
        );
    }
}
