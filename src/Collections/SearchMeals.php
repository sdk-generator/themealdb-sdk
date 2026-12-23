<?php
declare(strict_types=1);

namespace TheMealDbSDK\Collections;

use \TheMealDbSDK\DTO\SearchMealsItem;
use \TypedArray\TypedCollection;

final class SearchMeals extends TypedCollection
{
    protected SearchMealsItem $type;
}
