<?php
/** OpenCart 3 settings and event lifecycle. */
class ControllerExtensionModuleSmartMetatags extends Controller {
    private $error = array();
    private $settingKeys = array(
        'module_smart_metatags_status',
        'module_smart_metatags_product_title',
        'module_smart_metatags_product_description',
        'module_smart_metatags_category_title',
        'module_smart_metatags_category_description'
    );

    public function index() {
        $this->load->language('extension/module/smart_metatags');
        $this->document->setTitle($this->language->get('heading_title'));
        $this->load->model('setting/setting');

        if ($this->request->server['REQUEST_METHOD'] === 'POST' && $this->validate()) {
            $settings = array();
            foreach ($this->settingKeys as $key) {
                $settings[$key] = isset($this->request->post[$key]) ? $this->request->post[$key] : '';
            }
            $settings['module_smart_metatags_status'] = (int)$settings['module_smart_metatags_status'] ? 1 : 0;
            $this->model_setting_setting->editSetting('module_smart_metatags', $settings);
            $this->session->data['success'] = $this->language->get('text_success');
            $this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
            return;
        }

        $data = array();
        foreach (array('heading_title', 'text_edit', 'text_enabled', 'text_disabled', 'text_home', 'text_extension', 'text_help', 'text_product', 'text_category', 'text_variable_h1', 'text_variable_name', 'entry_status', 'entry_title', 'entry_description', 'button_save', 'button_cancel') as $key) {
            $data[$key] = $this->language->get($key);
        }
        $data['error_warning'] = isset($this->error['warning']) ? $this->error['warning'] : '';
        $data['breadcrumbs'] = array(
            array('text' => $this->language->get('text_home'), 'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)),
            array('text' => $this->language->get('text_extension'), 'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true)),
            array('text' => $this->language->get('heading_title'), 'href' => $this->url->link('extension/module/smart_metatags', 'user_token=' . $this->session->data['user_token'], true))
        );
        $data['action'] = $this->url->link('extension/module/smart_metatags', 'user_token=' . $this->session->data['user_token'], true);
        $data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);

        $defaults = array(
            'module_smart_metatags_status' => 0,
            'module_smart_metatags_product_title' => '{h1} — купить онлайн',
            'module_smart_metatags_product_description' => '{h1} — характеристики и цены.',
            'module_smart_metatags_category_title' => '{h1} — каталог и цены',
            'module_smart_metatags_category_description' => '{h1} — ассортимент и доставка.'
        );
        foreach ($this->settingKeys as $key) {
            if (isset($this->request->post[$key])) {
                $data[$key] = $this->request->post[$key];
            } else {
                $value = $this->config->get($key);
                $data[$key] = $value === null ? $defaults[$key] : $value;
            }
        }
        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');
        $this->response->setOutput($this->load->view('extension/module/smart_metatags', $data));
    }

    public function install() {
        if (!$this->user->hasPermission('modify', 'extension/extension/module')) {
            return;
        }
        $this->load->model('setting/event');
        $events = array(
            'smart_metatags_product' => array('catalog/model/catalog/product/getProduct/after', 'extension/module/smart_metatags/productAfter'),
            'smart_metatags_category' => array('catalog/model/catalog/category/getCategory/after', 'extension/module/smart_metatags/categoryAfter')
        );
        foreach ($events as $code => $event) {
            $this->model_setting_event->deleteEventByCode($code);
            $this->model_setting_event->addEvent($code, $event[0], $event[1]);
        }
    }

    public function uninstall() {
        if (!$this->user->hasPermission('modify', 'extension/extension/module')) {
            return;
        }
        $this->load->model('setting/event');
        $this->model_setting_event->deleteEventByCode('smart_metatags_product');
        $this->model_setting_event->deleteEventByCode('smart_metatags_category');
        $this->load->model('setting/setting');
        $this->model_setting_setting->deleteSetting('module_smart_metatags');
    }

    protected function validate() {
        if (!$this->user->hasPermission('modify', 'extension/module/smart_metatags')) {
            $this->error['warning'] = $this->language->get('error_permission');
            return false;
        }
        foreach ($this->settingKeys as $key) {
            if ($key === 'module_smart_metatags_status') {
                continue;
            }
            $mask = isset($this->request->post[$key]) ? (string)$this->request->post[$key] : '';
            $max = strpos($key, '_description') !== false ? 1024 : 512;
            if (utf8_strlen($mask) > $max) {
                $this->error['warning'] = sprintf($this->language->get('error_length'), $max);
                return false;
            }
            $withoutTokens = str_replace(array('{h1}', '{name}'), '', $mask);
            if (strpos($withoutTokens, '{') !== false || strpos($withoutTokens, '}') !== false ||
                strpos($mask, '<') !== false || strpos($mask, '>') !== false) {
                $this->error['warning'] = $this->language->get('error_mask');
                return false;
            }
        }
        return true;
    }
}
