<?php

namespace Seblhaire\DateRangePickerHelper\Services;

use Seblhaire\DateRangePickerHelper\Classes\DateRangePickerProvider;
use Seblhaire\DateRangePickerHelper\Contracts\DateRangePickerHelperServiceContract;
use Carbon\Carbon;

final class DateRangePickerHelperService implements DateRangePickerHelperServiceContract {

    public static $instances = [];

    public function init(
            string $calendarElement, 
            Carbon $start, 
            Carbon $end, 
            ?Carbon $min, 
            ?Carbon $max, 
            array $options = []
    ): DateRangePickerProvider {
        self::$instances[$calendarElement] = new DateRangePickerProvider($calendarElement, $start, $end, $min, $max, $options);
        return self::$instances[$calendarElement];
    }

    public function getCalendar(string $calendarElement = ''): DateRangePickerHelperServiceContract {
        if ($calendarElement == '') {
            return reset(self::$instances);
        }
        return self::$instances[$calendarElement];
    }

    public function setSingleCalendar(string $luxondate, string $calendarElement = ''): string {
        return $this->getCalendar($calendarElement)->setSingleCalendar($luxondate);
    }

    public function setDoubleCalendar(string $luxonstartdate, string $luxonenddate, string $calendarElement = ''): string {
        return $this->getCalendar($calendarElement)->setDoubleCalendar($luxonstartdate, $luxonenddate);
    }

    public function setStartDate(string $luxondate, string $calendarElement = ''): string {
        return $this->getCalendar($calendarElement)->setStartDate($luxondate);
    }

    public function setEndDate(string $luxondate, string $calendarElement = ''): string {
        return $this->getCalendar($calendarElement)->setEndDate($luxondate);
    }

    public function setCalLabelSingle(string $luxondate, string $calendarElement = ''): string {
        return $this->getCalendar($calendarElement)->setCalLabelSingle($luxondate);
    }

    public function setCalLabelDouble(string $luxonstartdate, string $luxonenddate, string $calendarElement = ''): string {
        return $this->getCalendar($calendarElement)->setCalLabelDouble($luxonstartdate, $luxonenddate);
    }

    public function getStartDate(string $calendarElement = ''): string {
        return $this->getCalendar($calendarElement)->getStartDate();
    }

    public function getEndDate(string $calendarElement = ''): string {
        return $this->getCalendar($calendarElement)->getEndDate();
    }

    public function output($calendarElement = ''): string {
        return $this->getCalendar($calendarElement)->output();
    }
}
