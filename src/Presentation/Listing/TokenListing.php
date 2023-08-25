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

namespace srag\Plugins\SrCodeRedeem\Presentation\Listing;

use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Repositories;
use ILIAS\UI\Component\Table\PresentationRow;
use ILIAS\UI\Component\Dropdown\Standard;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeExpiryDateComputer;
use ILIAS\UI\Component\Table\Presentation;
use ILIAS\UI\Component\Input\Container\Filter\Filter;
use srag\Plugins\SrCodeRedeem\Presentation\PresentationDTO;
use ILIAS\UI\Component\ViewControl\Pagination;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class TokenListing
{
    public const PAGE = 'page';

    /**
     * @var \ILIAS\UI\Factory
     */
    private $ui_factory;
    /**
     * @var Repositories
     */
    private $repositories;
    /**
     * @var \ilCtrl
     */
    private $ctrl;
    /**
     * @var \ilSrCrTranslator
     */
    private $translator;
    /**
     * @var SchemeExpiryDateComputer
     */
    private $scheme_expirations;
    /**
     * @var \ilUIFilterService
     */
    private $filter_service;
    /**
     * @var \ILIAS\DI\HTTPServices
     */
    private $http;

    public function __construct(
        Repositories $repositories
    ) {
        $container = Container::getInstance();
        $this->http = $container->dic()->http();
        $this->filter_service = $container->dic()->uiService()->filter();
        $this->ui_factory = $container->dic()->ui()->factory();
        $this->repositories = $repositories;
        $this->translator = $container->translator();
        $this->ctrl = $container->dic()->ctrl();
    }

    /**
     * @return int
     */
    protected function determinePage() : int
    {
        return (int) ($this->http->request()->getQueryParams()[self::PAGE] ?? 0);
    }

    public function getFilterData(?Filter $filter = null) : ?array
    {
        return $this->filter_service->getData($filter === null ? $this->getFilter() : $filter);
    }

    public function getFilter() : Filter
    {
        return $this->filter_service->standard(
            'token_filter',
            $this->ctrl->getLinkTargetByClass(\ilSrCrTokenAdministrationGUI::class, 'applyFilter'),
            [
                'token' => $this->ui_factory->input()->field()->text(
                    $this->translator->txt('token')
                ),
                'batch' => $this->ui_factory->input()->field()->select(
                    $this->translator->txt('reference'),
                    $this->repositories->batches()->getBatchNamesAsArray()
                ),
                'redeemed' => $this->ui_factory->input()->field()->select(
                    $this->translator->txt('token_redeemed'),
                    [
                        'no' => $this->translator->txt('no'),
                        'yes' => $this->translator->txt('yes'),
                    ]
                )->withValue('no'),
            ],
            [
                true,
                true,
                true
            ],
            true,
            true
        );
    }

    private function getPagination(TokenListingViewControl $view) : Pagination
    {
        return $this->ui_factory->viewControl()
                                ->pagination()
                                ->withCurrentPage($view->getPage())
                                ->withPageSize($view->getLimit())
                                ->withMaxPaginationButtons(24)
                                ->withDropdownAt(25)
                                ->withTotalEntries(
                                    $this->repositories->presentation()->getTotal($view->getFilterData())
                                )
                                ->withTargetURL(
                                    $this->ctrl->getLinkTargetByClass(
                                        \ilSrCrTokenAdministrationGUI::class,
                                        \ilSrCrTokenAdministrationGUI::CMD_INDEX
                                    ),
                                    self::PAGE
                                );
    }

    private function getTable(TokenListingViewControl $view) : Presentation
    {
        return $this->ui_factory->table()
                                ->presentation(
                                    $this->translator->txt('tokens'),
                                    [],
                                    $this->getMapping()
                                )
                                ->withData(
                                    $this->repositories->presentation()->getFilteredData(
                                        $view->getFilterData(),
                                        $view->getOrderField(),
                                        $view->getPage(),
                                        $view->getLimit()
                                    )
                                );
    }

    public function getComponents() : array
    {
        $filter = $this->getFilter();
        $filter_data = $this->getFilterData($filter) ?? [];
        $view = new TokenListingViewControl($filter_data, $this->determinePage(), 20);

        return [
            $filter,
            $this->getTable($view)->withViewControls([
                $this->getPagination($view)
            ])
        ];
    }

    /**
     * @return \Closure
     */
    protected function getMapping() : \Closure
    {
        return function (
            PresentationRow $row,
            PresentationDTO $dto
        ) : PresentationRow {
            $created_on = $dto->getCreatedOn() === null
                ? $this->translator->txt('unknown')
                : $dto->getCreatedOn()->format('d.m.Y H:i:s');

            $redeemed_on = $dto->getRedeemedOn() === null
                ? $this->translator->txt('not_yet_redeemed')
                : $dto->getRedeemedOn()->format('d.m.Y H:i:s');

            $actions = $this->repositories->actions()->getAssignments($dto->getTokenId());

            $action_info = [];
            foreach ($actions as $action) {
                $revoke_scheme = $this->repositories->revokeSchemes()->getAssignment($action->getId());
                if ($revoke_scheme !== null && $dto->getRedeemedOn() !== null) {
                    $expiry_date = $revoke_scheme->computeExpiryDate($dto->getRedeemedOn())->format('d.m.Y');
                } elseif ($revoke_scheme) {
                    $expiry_date = $revoke_scheme->getExpiryDeclaration($this->translator);
                } else {
                    $expiry_date = $this->translator->txt('unknown');
                }

                $action_info[$this->translator->txt('action_' . $action->getType()) . ': '] = $action->getOptions(
                    )->getAsPresentationString()
                    . '<br>'
                    . $this->translator->txt('valid_to')
                    . ': ' . $expiry_date;
            }

            $information = [
                $this->translator->txt('token_created_on') . ': ' => $created_on,
                $this->translator->txt('token_redeemed_on') . ': ' => $redeemed_on,
            ];
            return $row
                ->withHeadline($dto->getToken())
                ->withAction(
                    $this->buildActions($dto)
                )
                ->withFurtherFields(
                    $action_info
                )
                ->withContent(
                    $this->ui_factory->listing()->descriptive($information)
                )
                ->withImportantFields($information);
        };
    }

    private function buildActions(PresentationDTO $token) : Standard
    {
        $this->ctrl->setParameterByClass(
            \ilSrCrTokenAdministrationGUI::class,
            \ilSrCrTokenAdministrationGUI::P_TOKEN_ID,
            $token->getTokenId()
        );

        $items = [];
        if ($token->getRedeemedOn() === null) {
            $items[] = $this->ui_factory->link()->standard(
                $this->translator->txt('token_delete'),
                $this->ctrl->getLinkTargetByClass(
                    \ilSrCrTokenAdministrationGUI::class,
                    \ilSrCrTokenAdministrationGUI::CMD_CONFIRM_DELETE
                )
            );
        }

        // later
        /*
        $items[] = $this->ui_factory->link()->standard(
                            $this->translator->txt('edit_actions'),
                            $this->ctrl->getLinkTargetByClass(
                                \ilSrCrTokenAdministrationGUI::class,
                                \ilSrCrTokenAdministrationGUI::CMD_EDIT_ACTIONS
                            )
                        );
        $items[] = $this->ui_factory->link()->standard(
                            $this->translator->txt('edit_revoke_scheme'),
                            $this->ctrl->getLinkTargetByClass(
                                \ilSrCrTokenAdministrationGUI::class,
                                \ilSrCrTokenAdministrationGUI::CMD_EDIT_REVOKE_SCHEME
                            )
                        );*/

        return $this->ui_factory->dropdown()->standard(
            $items
        );
    }
}
