<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Action\AssignRoles;

use srag\Plugins\SrCodeRedeem\Action\ActionOptions;
use srag\Plugins\SrCodeRedeem\Helper\FormElementHelper;
use ILIAS\UI\Component\Input\Input;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class AssignRolesOptions implements ActionOptions
{
    use FormElementHelper;

    private const ROLE_IDS = 'role_ids';
    private $rbac_review;
    /**
     * @var int[]
     */
    protected $role_ids = [4];

    public function importDataAsArray(array $data): void
    {
        $this->role_ids = $data[self::ROLE_IDS] ?? [];
    }

    public function getRoleIds(): array
    {
        return $this->role_ids;
    }

    public function exportDataAsArray(): array
    {
        return [
            self::ROLE_IDS => $this->role_ids
        ];
    }

    public function asFormElement(): Input
    {
        return $this->fieldFactory()
                    ->multiSelect(
                        $this->translator()->txt('role_selection'),
                        $this->getRoleOptions(),
                        $this->translator()->txt('role_selection_byline')
                    )
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($value): static {
                            $this->role_ids = array_map('intval', $value);
                            return $this;
                        })
                    )->withValue($this->role_ids);
    }

    private function getRoleOptions(): array
    {
        $rbac_review = $this->getFormDependencies()->container()->dic()->rbac()->review();

        $filtered = [14];
        $roles = [];

        $add_role = static function (array $role_data) use (&$roles, $filtered): void {
            $role_id = (int) $role_data['obj_id'];
            if (in_array($role_id, $filtered)) {
                return;
            }
            $roles[$role_id] = $role_data['title'];
        };

        // Global Roles First
        foreach ($rbac_review->getRolesByFilter(\ilRbacReview::FILTER_ALL_GLOBAL) as $role) {
            $add_role($role);
        }

        // Then Local Roles (self created)
        foreach ($rbac_review->getRolesByFilter(\ilRbacReview::FILTER_NOT_INTERNAL) as $role) {
            $add_role($role);
        }

        return $roles;
    }

    public function getAsPresentationString(): string
    {
        $roles = $this->getRoleOptions();
        $role_names = [];
        foreach ($this->role_ids as $role_id) {
            if (isset($roles[$role_id])) {
                $role_names[] = $roles[$role_id];
            }
        }
        return implode(', ', $role_names);
    }
}
