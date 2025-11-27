<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

use srag\Plugins\SrCodeRedeem\Repositories;
use Psr\Http\Message\ResponseInterface;
use srag\Plugins\SrCodeRedeem\Token\MultiTokenForm;
use srag\Plugins\SrCodeRedeem\Action\ActionForm;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeForm;
use srag\Plugins\SrCodeRedeem\Presentation\Listing\TokenListing;
use ILIAS\Filesystem\Stream\Streams;
use srag\Plugins\SrCodeRedeem\Token\TokenBuilder;
use srag\Plugins\SrCodeRedeem\Presentation\PresentationDTO;

/**
 * @author            Fabian Schmid <fabian@sr.solutions>
 * @ilCtrl_isCalledBy ilSrCrTokenAdministrationGUI: ilSrCodeRedeemDispatcherGUI
 */
class ilSrCrTokenAdministrationGUI extends ilSrCrAbstractGUI
{
    public const P_TOKEN_ID = 'token_id';
    private const CMD_ADD_TOKENS = 'addTokens';
    private const CMD_CREATE_TOKENS = 'createTokens';
    public const CMD_CONFIRM_DELETE = 'confirmDeleteToken';
    public const CMD_EDIT_ACTIONS = 'editActions';
    public const CMD_EDIT_REVOKE_SCHEME = 'editRevokeScheme';
    private const CMD_DOWNLOAD_FILTERED = 'downloadFiltered';

    private MultiTokenForm $multi_form;
    private Repositories $repositories;
    private ResponseInterface $response;
    /**
     * @var \ILIAS\DI\HTTPServices
     */
    private $http;
    private ilGlobalTemplateInterface $global_template;

    public function __construct()
    {
        parent::__construct();
        $this->multi_form = new MultiTokenForm(
            new ActionForm(),
            new RevokeSchemeForm(),
            $this->ctrl->getFormAction($this, self::CMD_CREATE_TOKENS)
        );
        $this->repositories = $this->container->repositories();
        $this->response = $this->container->dic()->http()->response();
        $this->http = $this->container->dic()->http();
        $this->global_template = $this->container->dic()->ui()->mainTemplate();
    }

    protected function index(): void
    {
        $this->container->dic()->toolbar()->addComponent(
            $this->ui_factory->button()->primary(
                $this->translator->txt('create_tokens'),
                $this->ctrl->getLinkTargetByClass(
                    self::class,
                    self::CMD_ADD_TOKENS
                )
            )
        );

        $this->container->dic()->toolbar()->addComponent(
            $this->ui_factory->button()->standard(
                $this->translator->txt('download_filtered'),
                $this->ctrl->getLinkTargetByClass(
                    self::class,
                    self::CMD_DOWNLOAD_FILTERED
                )
            )
        );

        $listing = new TokenListing($this->repositories);

        $this->renderMultiple(
            $listing->getComponents()
        );
    }

    protected function applyFilter(): void
    {
        $listing = new TokenListing($this->repositories);
        $listing->getFilter();
        $this->ctrl->setParameter($this, TokenListing::PAGE, 0);
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    protected function downloadFiltered(): void
    {
        $listing = new TokenListing($this->repositories);
        $filter_data = $listing->getFilterData();

        $filtered_data = $this->repositories->presentation()->getFilteredData($filter_data, 'created_at');

        $stream = fopen('php://memory', 'rb+');

        fputcsv($stream, [
            $this->translator->txt('token'),
            $this->translator->txt('action_1'),
            $this->translator->txt('token_created_on'),
            $this->translator->txt('token_redeemed_on'),
        ], ";");

        array_walk($filtered_data, function (PresentationDTO $t) use ($stream): void {
            $actions = $this->repositories->actions()->getAssignments($t->getTokenId());

            $action_string = '';
            foreach ($actions as $action) {
                $action_string .= $action->getOptions()->getAsPresentationString();
            }
            fputcsv($stream, [
                $t->getToken(),
                $action_string,
                $t->getCreatedOn() === null ? '' : $t->getCreatedOn()->format('d.m.Y H:i:s'),
                $t->getRedeemedOn() === null ? '' : $t->getRedeemedOn()->format('d.m.Y H:i:s'),
            ], ";");
        });

        $this->http->saveResponse(
            $this->response->withHeader('Content-Type', 'text/csv')
                           ->withHeader('Content-Disposition', 'attachment; filename="Tokens.csv"')
                           ->withHeader('Pragma', 'no-cache')
                           ->withHeader('Expires', '0')
                           ->withBody(Streams::ofResource($stream))
        );
        $this->http->sendResponse();
        $this->http->close();
    }

    protected function addTokens(): void
    {
        $this->render(
            $this->multi_form->asForm()
        );
    }

    protected function createTokens(): void
    {
        $builder = new TokenBuilder();
        if (!$builder->buildAndStore(
            $this->multi_form,
            $this->request
        )) {
            $this->render($this->multi_form->asForm()->withRequest($this->request));
            return;
        }
        $this->container->dic()->ui()->mainTemplate()->setOnScreenMessage(
            'success',
            $this->translator->txt('tokens_created')
        );
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    protected function confirmDeleteToken(): void
    {
        $token_id = (int) ($this->request->getQueryParams()[self::P_TOKEN_ID] ?? -1);

        $token = $this->repositories->tokens()->get($token_id);
        if ($token !== null) {
            $this->repositories->tokens()->delete(
                $token,
                $this->repositories->batches(),
                $this->repositories->actions(),
                $this->repositories->revokeSchemes()
            );
        }
        $this->global_template->setOnScreenMessage(
            ilGlobalTemplateInterface::MESSAGE_TYPE_SUCCESS,
            $this->translator->txt('token_deleted'),
            true
        );
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    protected function setupGlobalTemplate(
        ilGlobalTemplateInterface $template,
        ilSrCrTabManager $tabs
    ): void {
        $template->setTitle($this->translator->txt("administrate_tokens"));
        $tabs->addConfigurationTab(true, ilSrCrTabManager::TAB_ADMINISTRATE_TOKENS);
    }

    protected function canUserExecute(ilSrCrAccessHandler $access_handler, string $command): bool
    {
        return $access_handler->isAdministrator();
    }
}
