<?php

namespace App\Admin\Extensions\Exporters;

use App\Helpers\AdminHelper;
use Encore\Admin\Grid;
use Encore\Admin\Grid\Exporters\ExcelExporter;

class GridExcelExporter extends ExcelExporter
{

    public function __construct(?Grid $grid = null, $headings = null, $fileName = null)
    {
        parent::__construct($grid);
        $this->fileName = $fileName ?? 'export_'.date('Ymd_His').'.xlsx';
        $this->columns = AdminHelper::getGridColumns($grid);
        $this->headings = $headings;
    }
}
