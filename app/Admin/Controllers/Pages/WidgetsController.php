<?php

namespace App\Admin\Controllers\Pages;

use Encore\Admin\Layout\Column;
use Encore\Admin\Layout\Content;
use App\Http\Controllers\Controller;
use Encore\Admin\Layout\Row;
use Encore\Admin\Widgets;
#
use App\Models\Users\Artists;

class WidgetsController extends Controller
{
    public function description(Content $content)
    {
        $content->title(__('menu.dashboard.title'));
        $content->description('Description...');

        $content->row(function ($row) {
            $row->column(6, new Widgets\InfoBox('Artists', 'user-secret', 'aqua', '/admin/users/artists', Artists::count()));
            $row->column(6, new Widgets\InfoBox('Fans', 'users', 'green', '/admin/users/fans', Artists::count()));
            // $row->column(3, new Widgets\InfoBox('Articles', 'book', 'yellow', '/demo/articles', '2786'));
            // $row->column(3, new Widgets\InfoBox('Documents', 'file', 'red', '/demo/files', '698726'));
        });

        return $content;
    }
}
