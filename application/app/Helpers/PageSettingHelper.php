<?php

namespace App\Helpers;

class PageSettingHelper extends Helper
{
    private array $_pageSettings = [];

    public function __construct(string $title)
    {
        parent::__construct();

        $title = __("lang.$title");

        $this->_pageSettings = [
            'heading' => $title,
            'crumbs' => [$title],
            'crumbs_special_class' => 'main-pages-crumbs',
            'page' => $title,
            'no_results_message' => __('lang.error_not_found'),
            'no_results_sub_message' => __('lang.no_results_found'),
            'meta_title' => $title,
            'source' => 'list',
            'section' => 'default',
            'add_button_visible' => false,
        ];
    }

    public static function create(string $title): static
    {
        return new static($title);
    }

    public function get($key = null)
    {
        if (is_null($key)) {
            return $this->_pageSettings;
        }
        return $this->_pageSettings[$key] ?? null;
    }

    public function setActiveMenu(...$params): static
    {
        foreach($params as $param) {
            $this->_pageSettings[$param] = 'active';
        }
        return $this;
    }

    public function setSource($source): static
    {
        $this->_pageSettings['source'] = $source;
        return $this;
    }

    public function setBreadCrumbClass($class): static
    {
        $this->_pageSettings['crumbs_special_class'] = $class;
        return $this;
    }

    public function setBreadCrumbs($crumbs): static
    {
        $this->_pageSettings['crumbs'] = $crumbs;
        return $this;
    }

    public function setAddButtonClasses($classes): static
    {
        $this->_pageSettings['add_button_classes'] = $classes;
        return $this;
    }

    public function setLoadMoreButtonRoute($route): static
    {
        $this->_pageSettings['load_more_button_route'] = $route;
        return $this;
    }

    public function setSection($section): static
    {
        $this->_pageSettings['section'] = $section;
        return $this;
    }

    public function setAddButton($modalTitle, $actionUrl = null, $htmlBodyId = 'commonModalBody'): static
    {
        $this->_pageSettings += [
            'add_button_visible' => true,
            'add_button_classes' => '',
            'add_modal_title' => __("lang.$modalTitle"),
            'add_modal_action_ajax_class' => '',
            'add_modal_action_ajax_loading_target' => $htmlBodyId,
            'add_modal_action_method' => 'POST',
        ];

        if (!is_null($actionUrl)) {
            $this->_pageSettings += [
                'add_modal_create_url' => url("$actionUrl/create"),
                'add_modal_action_url' => url($actionUrl),
            ];
        }

        return $this;
    }

    public function set(string $key, $value): static
    {
        $this->_pageSettings[$key] = $value;
        return $this;
    }

    public function is($key, $value): bool
    {
        return isset($this->_pageSettings[$key]) && $this->_pageSettings[$key] === $value;
    }
}
