<?php

namespace App\Http\Requests\Traits;

trait WithPriceInputTrait
{
    protected function prepareForValidation(): void
    {
        if (!property_exists($this, 'priceInputKeys')) {
            return;
        }

        $data = $this->all();

        foreach ($this->priceInputKeys as $element) {
            if (is_string($element)) {
                if (isset($data[$element])) {
                    $data[$element] = $this->convertStringToNumber($data[$element]);
                }
                continue;
            }

            if (!is_array($element)) {
                continue;
            }

            if (count($element) === 2) {
                [$parent, $child] = $element;

                if (!isset($data[$parent]) || !is_array($data[$parent])) {
                    continue;
                }

                foreach ($data[$parent] as $index => $item) {
                    if (!isset($item[$child])) {
                        continue;
                    }
                    $data[$parent][$index][$child] = $this->convertStringToNumber($item[$child]);
                }
            }
        }

        $this->replace($data);
    }

    private function convertStringToNumber($value): int
    {
        if (!is_string($value)) {
            return 0;
        }

        $cleaned = preg_replace('/[^\d.]/', '', (string)$value);

        if ($cleaned === '' || !is_numeric($cleaned)) {
            return 0;
        }

        return intval($cleaned);
    }
}
