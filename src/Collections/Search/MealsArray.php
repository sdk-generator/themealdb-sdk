<?php

declare(strict_types=1);

namespace TheMealDbSDK\Collections\Search;

/** @extends \TypedArray\TypedArray<\TheMealDbSDK\DTOs\Search\MealsDTO> */
final class MealsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \TheMealDbSDK\DTOs\Search\MealsDTO::class;
}
