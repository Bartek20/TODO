<?php

class BaseView {
    public $hasSidebar {
        get {
            return method_exists($this, 'sidebar');
        }
    }
    
    public function main() {}
    
    public function scripts() {
        return [];
    }
}