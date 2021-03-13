<?php

namespace App\Misc;

use App\Entity\Item;
use App\Entity\Measurement;

class ItemCalculator
{
    public function computeWeight(Item $item)
    {
        $measurements = $item->getMeasurements();
        if ($measurements->count() > 0) {
            $weights = $item->getMeasurements()->map(function (Measurement $measurement) {
                return $this->getMeasurementWeight($measurement);
            })->toArray();
            $weight = array_sum($weights) / count($weights);
            $item->setWeight($weight);
        }
    }

    public function getMeasurementWeight(Measurement $measurement)
    {
        if (null === $measurement->getWeightUnit() || null === $measurement->getVolumeUnit()) {
            return 0;
        }

        return ($measurement->getWeightAmount() * $measurement->getWeightUnit()->getFactor())
            / ($measurement->getVolumeAmount() * $measurement->getVolumeUnit()->getFactor());
    }
}
