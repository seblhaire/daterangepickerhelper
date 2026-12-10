<?php

namespace Seblhaire\DateRangePickerHelper\Facades;

use Illuminate\Support\Facades\Facade;

final class DateRangePickerHelper extends Facade {

    protected static function getFacadeAccessor() {
        return 'DateRangePickerHelperService';
    }
}
