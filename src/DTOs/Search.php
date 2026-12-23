<?php
declare(strict_types=1);

namespace TheMealDbSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \TheMealDbSDK\Collections\SearchMeals;

final class Search extends DTO
{
    public ?SearchMeals $meals;
}
