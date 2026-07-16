<?php

declare(strict_types=1);

namespace Capell\ThemeBlog\Actions;

use Capell\FoundationTheme\Contracts\InstallsThemeDemo;
use Capell\FoundationTheme\Data\ThemeDemoInstallData;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageInstaller;
use Capell\ThemeBlog\Support\Demo\BlogDemoContent;
use Lorisleiva\Actions\Concerns\AsFake;
use Lorisleiva\Actions\Concerns\AsObject;

final class InstallBlogThemeDemoAction implements InstallsThemeDemo
{
    use AsFake;
    use AsObject;

    public function handle(ThemeDemoInstallData $data): int
    {
        return ThemeDemoPageInstaller::run($data, 'blog', 'Blog', new BlogDemoContent);
    }
}
