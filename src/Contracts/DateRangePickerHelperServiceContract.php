<?php

namespace Seblhaire\DateRangePickerHelper\Contracts;

use Seblhaire\DateRangePickerHelper\Classes\DateRangePickerProvider;
use Carbon\Carbon;


interface DateRangePickerHelperServiceContract {

    public function init(
            string $calendarElement, 
            Carbon $start, 
            Carbon $end, 
            ?Carbon $min, 
            ?Carbon $max, 
            array $options = []
    ): DateRangePickerProvider;

    public function getCalendar(string $calendarElement = ''): DateRangePickerHelperServiceContract;

    public function setSingleCalendar(string $luxondate, string $calendarElement = ''): string;

    public function setDoubleCalendar(string $luxonstartdate, string $luxonenddate, string $calendarElement = ''): string;

    public function setStartDate(string $luxondate, string $calendarElement = ''): string;

    public function setEndDate(string $luxondate, string $calendarElement = ''): string;

    public function setCalLabelSingle(string $luxondate, string $calendarElement = ''): string;

    public function setCalLabelDouble(string $luxonstartdate, string $luxonenddate, string $calendarElement = ''): string;

    public function getStartDate(string $calendarElement = ''): string;

    public function getEndDate(string $calendarElement = ''): string;

    public function output(string $calendarElement = ''): string;
}
