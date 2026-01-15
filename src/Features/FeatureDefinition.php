<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Features;

final class FeatureDefinition
{
    public function __construct(
        public readonly string $key,
        public readonly string $name,
        public readonly ?string $description = null,
        public readonly FeatureType $type = FeatureType::Limit,
        public readonly ?string $groupName = null,
        public readonly ?string $unit = null,
        public readonly int $sortOrder = 0,
        public readonly bool $isActive = true,
    ) {}

    /** @return array{key:string,name:string,description:?string,type:string,group_name:?string,unit:?string,sort_order:int,is_active:bool} */
    public function toDatabaseAttributes(): array
    {
        return [
            'key' => $this->key,
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type->value,
            'group_name' => $this->groupName,
            'unit' => $this->unit,
            'sort_order' => $this->sortOrder,
            'is_active' => $this->isActive,
        ];
    }
}
