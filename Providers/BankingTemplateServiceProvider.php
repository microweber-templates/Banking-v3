<?php

namespace Templates\Banking\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class BankingTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Banking';

    protected string $moduleNameLower = 'banking';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
