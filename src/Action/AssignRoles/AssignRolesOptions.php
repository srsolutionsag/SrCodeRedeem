<?php

/**
 * This file is part of ILIAS, a powerful learning management system
 * published by ILIAS open source e-Learning e.V.
 *
 * ILIAS is licensed with the GPL-3.0,
 * see https://www.gnu.org/licenses/gpl-3.0.en.html
 * You should have received a copy of said license along with the
 * source code, too.
 *
 * If this is not the case or you just want to try ILIAS, you'll find
 * us at:
 * https://www.ilias.de
 * https://github.com/ILIAS-eLearning
 */

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Action\AssignRoles;

use srag\Plugins\SrCodeRedeem\Action\ActionOptions;
use ILIAS\UI\Component\Input\Field\Input;
use srag\Plugins\SrCodeRedeem\Helper\FormElementHelper;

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
                        $this->createCustomTrafo(function ($value) {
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
            $role_names[] = $roles[$role_id];
        }
        return implode(', ', $role_names);
    }
}
