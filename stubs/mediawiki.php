<?php

// Stubs for MediaWiki core classes not available at PHPStan analysis time.
// Only methods actually called in extension src/ are declared.

namespace {

    function wfMessage(string $key, mixed ...$params): \MediaWiki\Message\Message {}

    function wfTimestampNow(): string {}

    class StatusValue
    {
        public static function newGood(mixed $value = null): static {}
        public function fatal(mixed $message, mixed ...$parameters): static {}
    }

}

namespace MediaWiki\Title {

    class Title implements \MediaWiki\Linker\LinkTarget
    {
        public function getBaseText(): string {}
        public function inNamespace(int $ns): bool {}
        public function getPrefixedText(): string {}
        public static function newFromText(?string $text, int $defaultNamespace = 0): ?self {}
        public function getNamespace(): int {}
        public function getDBkey(): string {}
        public function getFullText(): string {}
        public function isExternal(): bool {}
        public function getPrefixedDBkey(): string {}
        public function getFragment(): string {}
        public function getFragmentForURL(): string {}
        public function getLocalURL(): string {}
        public function getPrefixedURL(): string {}
        public function getArticleID(): int {}
        public function getPageLanguage(): \MediaWiki\Language\Language {}
    }

}

namespace MediaWiki {

    class MediaWikiServices
    {
        public static function getInstance(): self {}
        public function getConnectionProvider(): \Wikimedia\Rdbms\IConnectionProvider {}
        public function getRepoGroup(): \MediaWiki\FileRepo\RepoGroup {}
        public function getConfigFactory(): \MediaWiki\Config\ConfigFactory {}
        public function getHookContainer(): \MediaWiki\HookContainer\HookContainer {}
        public function getWatchlistManager(): \MediaWiki\Watchlist\WatchlistManager {}
        public function getGroupPermissionsLookup(): \MediaWiki\Permissions\GroupPermissionsLookup {}
        public function getRevisionLookup(): \MediaWiki\Revision\RevisionLookup {}
    }

    class MainConfigNames
    {
        public const EnableBotPasswords = 'EnableBotPasswords';
        public const RevokePermissions = 'RevokePermissions';
        public const AddGroups = 'AddGroups';
        public const RemoveGroups = 'RemoveGroups';
        public const GroupsAddToSelf = 'GroupsAddToSelf';
        public const GroupsRemoveFromSelf = 'GroupsRemoveFromSelf';
    }

}

namespace MediaWiki\Settings {

    class SettingsBuilder
    {
        public function overrideConfigValue(string $key, mixed $value): self {}
        public function putConfigValue(string $key, mixed $value): self {}
    }

}

namespace MediaWiki\Revision {

    class SlotRecord
    {
        public const MAIN = 'main';
    }

    interface RevisionRecord
    {
        public function getContent(string $role): ?\MediaWiki\Content\Content;
    }

    interface RevisionLookup
    {
        public function getRevisionByTitle(\MediaWiki\Title\Title $title, int $revId = 0, int $flags = 0): ?RevisionRecord;
    }

}

namespace MediaWiki\Output {

    class OutputPage
    {
        public function addMeta(string $name, string $content): void {}
        /** @param string|string[] $modules */
        public function addModuleStyles(mixed $modules): void {}
        public function addModules(string ...$modules): void {}
        public function addHTML(string $html): void {}
        public function getTitle(): \MediaWiki\Title\Title {}
        public function headElement(\MediaWiki\Skin\SkinTemplate $skin): string {}
        public function getContext(): \MediaWiki\Context\IContextSource {}
        public function getBottomScripts(): string {}
        public function addHeadItem(string $name, string $value): void {}
    }

}

namespace MediaWiki\Config {

    interface Config
    {
        /** @return mixed */
        public function get(string $name): mixed;
        public function has(string $name): bool;
    }

    class ConfigFactory
    {
        public function makeConfig(string $name): \MediaWiki\Config\Config {}
    }

}

namespace MediaWiki\Html {

    class Html
    {
        /** @param array<string, mixed> $attribs */
        public static function rawElement(string $element, array $attribs = [], string $contents = ''): string {}
        /** @param array<string, mixed> $attribs */
        public static function hidden(string $name, string $value, array $attribs = []): string {}
        /**
         * @param array<int|string, mixed> $attribs
         */
        public static function element(string $element, array $attribs = [], string $contents = ''): string {}
    }

}

namespace MediaWiki\Linker {

    interface LinkTarget {}

    class Linker
    {
        public static function tooltip(string $name, ?string $options = null): string {}
        /** @param array<string, mixed> $msgParams @return array<string, string> */
        public static function tooltipAndAccesskeyAttribs(string $name, array $msgParams = [], ?string $options = null): array {}
    }

}

namespace MediaWiki\Parser {

    interface PPFrame
    {
        /** @return array<string, mixed> */
        public function getNamedArguments(): array;
    }

    class PPTemplateFrame_Hash implements PPFrame
    {
        public int $depth;

        /** @return array<string, mixed> */
        public function getNamedArguments(): array {}
    }

    class Parser
    {
        public function setHook(string $tag, callable $callback): void {}
        public function getOutput(): ParserOutput {}
        public function recursiveTagParse(string $text, PPFrame|false $frame = false): string {}
        public function getTitle(): \MediaWiki\Title\Title {}
        public function getRevisionId(): ?int {}
        public function makeImageHtml(\MediaWiki\Linker\LinkTarget $link, string $options): string {}
    }

    class ParserOutput
    {
        public function updateCacheExpiry(int $seconds): void {}
        public function addHeadItem(string $section, string $tag = ''): void {}
        /** @param string[] $modules */
        public function addModules(array $modules): void {}
        public function addImage(string $name, mixed $timestamp = false, mixed $sha1 = false): void {}
        public function addLink(\MediaWiki\Title\Title $title, ?int $id = null): void {}
        public function addExternalLink(string $url): void {}
    }

    class Sanitizer
    {
        public static function escapeIdForAttribute(string $id, int $mode = 0): string {}
        public static function validateEmail(string $addr): bool {}
    }

}

namespace MediaWiki\Xml {

    class Xml
    {
        /** @param array<string, string>|null $attribs */
        public static function expandAttributes(?array $attribs): string {}
        /** @param array<string, mixed>|null $attribs */
        public static function element(string $element, ?array $attribs = null, string $contents = '', bool $allowShortTag = true): string {}
    }

}

namespace MediaWiki\HookContainer {

    class HookContainer
    {
        /** @param mixed[] $args */
        public function run(string $hook, array $args = []): bool {}
    }

}

namespace MediaWiki\Hook {

    interface BeforeInitializeHook
    {
        /**
         * @param \MediaWiki\Title\Title $title
         * @param null $unused
         * @param \MediaWiki\Output\OutputPage $output
         * @param \MediaWiki\User\User $user
         * @param \MediaWiki\Request\WebRequest $request
         * @param \MediaWiki\Actions\ActionEntryPoint $mediaWikiEntryPoint
         * @return bool|void
         */
        public function onBeforeInitialize($title, $unused, $output, $user, $request, $mediaWikiEntryPoint);
    }

    interface ApiBeforeMainHook
    {
        /**
         * @param \MediaWiki\Api\ApiMain $main
         * @return bool|void
         */
        public function onApiBeforeMain(&$main);
    }

}

namespace MediaWiki\Parser\Hook {

    interface ParserFirstCallInitHook
    {
        /** @param \MediaWiki\Parser\Parser $parser */
        public function onParserFirstCallInit($parser);
    }

}

namespace MediaWiki\Specials\Hook {

    interface UserLogoutCompleteHook
    {
        /**
         * @param \MediaWiki\User\User $user
         * @param string $inject_html
         * @param string $oldName
         * @return bool|void
         */
        public function onUserLogoutComplete($user, &$inject_html, $oldName);
    }

}

namespace MediaWiki\Watchlist {

    class WatchlistManager
    {
        public function isWatched(\MediaWiki\User\User $user, \MediaWiki\Title\Title $title): bool {}
    }

}

namespace MediaWiki\Permissions {

    class GroupPermissionsLookup
    {
        public function groupHasPermission(string $group, string $permission): bool {}

        /**
         * @param string[] $groups
         * @return string[]
         */
        public function getGroupPermissions(array $groups): array {}
    }

    interface Authority
    {
        public function isRegistered(): bool;
        public function isAllowed(string $permission): bool;
    }

}

namespace MediaWiki\ResourceLoader {

    class ResourceLoader
    {
        /** @param mixed[] $info */
        public function register(string $name, array $info): void {}
    }

    class Context {}

    abstract class Module
    {
        public const LOAD_STYLES = 'styles';
        public const LOAD_GENERAL = 'general';
        public const ORIGIN_CORE_SITEWIDE = 1;
        public const ORIGIN_USER_SITEWIDE = 3;

        /** @param mixed[]|null $options */
        public function __construct(?array $options = null) {}

        /** @return string|mixed[] */
        public function getScript(Context $context) {}

        /** @return mixed[] */
        public function getStyles(Context $context) {}

        /** @return string */
        public function getType() {}

        /** @return bool */
        public function enableModuleContentVersion() {}
    }

}

namespace MediaWiki\Context {

    interface IContextSource
    {
        public function getWikiPage(): \MediaWiki\Page\WikiPage;
        public function getTitle(): ?\MediaWiki\Title\Title;
        public function getRequest(): \MediaWiki\Request\WebRequest;
    }

    class RequestContext
    {
        public static function getMain(): self {}
        public function getUser(): \MediaWiki\User\User {}
        public function getRequest(): \MediaWiki\Request\WebRequest {}
    }

}

namespace MediaWiki\Exception {

    class MWException extends \Exception {}

    class UserNotLoggedIn extends \Exception {}

    class PermissionsError extends \Exception
    {
        public function __construct(?string $permission, mixed $status = []) {}
    }

}

namespace Wikimedia\Message {

    interface MessageSpecifier {}

    class MessageValue
    {
        public static function newFromSpecifier(MessageSpecifier $spec): self {}
    }

}

namespace MediaWiki\Rest {

    interface RequestInterface {}

    abstract class Handler {}

    class HttpException extends \Exception {}

    class LocalizedHttpException extends HttpException
    {
        /**
         * @param mixed[] $errorData
         */
        public function __construct(\Wikimedia\Message\MessageValue $messageValue, int $code = 500, array $errorData = []) {}
    }

}

namespace MediaWiki\Rest\Module {

    abstract class Module {}

}

namespace MediaWiki\Rest\Hook {

    interface RestCheckCanExecuteHook
    {
        public function onRestCheckCanExecute(
            \MediaWiki\Rest\Module\Module $module,
            \MediaWiki\Rest\Handler $handler,
            string $path,
            \MediaWiki\Rest\RequestInterface $request,
            ?\MediaWiki\Rest\HttpException &$error
        ): bool;
    }

}

namespace MediaWiki\Request {

    class WebRequest
    {
        /** @return string[] */
        public function getValueNames(): array {}
        public function getVal(string $name, mixed $default = null): mixed {}
        public function getCheck(string $name): bool {}
        public function getIP(): string {}
        /**
         * @return array<string, string>
         */
        public function getAllHeaders(): array {}
        public function getCookie(string $key, ?string $prefix = null, mixed $default = null): mixed {}
        public function getSession(): \MediaWiki\Session\Session {}
        public function response(): WebResponse {}
    }

    class WebResponse
    {
        /**
         * @param array<string, mixed> $options
         */
        public function setCookie(string $name, string $value, ?int $expire = 0, array $options = []): void {}

        /**
         * @param array<string, mixed> $options
         */
        public function clearCookie(string $name, array $options = []): void {}
    }

    class FauxRequest extends WebRequest
    {
        /** @param mixed[] $data */
        public function __construct(array $data = [], bool $wasPosted = false) {}
    }

}

namespace MediaWiki\EditPage {

    class EditPage
    {
        public function getTitle(): \MediaWiki\Title\Title {}
    }

}

namespace MediaWiki\Content {

    interface Content {}

    class TextContent implements Content
    {
        public function getText(): string {}
    }

}

namespace Wikimedia\Rdbms {

    interface IDBAccessObject
    {
        public const READ_NORMAL = 0;
        public const READ_LATEST = 1;
    }

    interface IConnectionProvider
    {
        public function getReplicaDatabase(): \Wikimedia\Rdbms\IReadableDatabase;
    }

    /**
     * @extends \Iterator<int, \stdClass>
     */
    interface IResultWrapper extends \Iterator
    {
        public function current(): \stdClass;
    }

    interface IReadableDatabase
    {
        public function select(
            mixed $tables,
            mixed $fields,
            mixed $conds = '',
            string $fname = '',
            array $options = [],
            array $join_conds = []
        ): \Wikimedia\Rdbms\IResultWrapper;
    }

}

namespace Aws {

    class StreamBody
    {
        public function getContents(): string {}
    }

    class Result
    {
        public function get(string $key): \Aws\StreamBody {}
    }

}

namespace Aws\S3 {

    class S3Client
    {
        /** @param mixed[] $args */
        public function getObject(array $args): \Aws\Result {}
        /** @param mixed[] $args */
        public function putObject(array $args): \Aws\Result {}
    }

}

namespace MediaWiki\User {

    class User
    {
        public function isAllowed(string $permission): bool {}
        public function isRegistered(): bool {}
        public function getName(): string {}
        public function getEmail(): string {}
        public function getEmailAuthenticationTimestamp(): ?string {}
        public function setEmail(string $str): void {}
        public function setEmailAuthenticationTimestamp(?string $timestamp): void {}
        public function getRealName(): string {}
        public function setRealName(string $str): void {}
        public function saveSettings(): void {}
        public function getInstanceFromPrimary(int $loadFlags = 1): ?self {}
        public function getRequest(): \MediaWiki\Request\WebRequest {}
        public function doLogout(): void {}
        public function getUserPage(): \MediaWiki\Title\Title {}
        public function invalidateCache(): void {}
    }

    class UserGroupManager
    {
        /**
         * @return string[]
         */
        public function listAllGroups(): array {}

        /**
         * @return string[]
         */
        public function getUserGroups(User $user, int $queryFlags = \Wikimedia\Rdbms\IDBAccessObject::READ_NORMAL): array {}

        /**
         * @return string[]
         */
        public function getUserEffectiveGroups(User $user, int $queryFlags = \Wikimedia\Rdbms\IDBAccessObject::READ_NORMAL, bool $recache = false): array {}
        public function addUserToGroup(User $user, string $group, ?string $expiry = null, bool $allowUpdate = false): bool {}
        public function removeUserFromGroup(User $user, string $group): bool {}
    }

    interface UserRigorOptions
    {
        public const RIGOR_CREATABLE = 'creatable';
        public const RIGOR_USABLE = 'usable';
        public const RIGOR_VALID = 'valid';
        public const RIGOR_NONE = 'none';
    }

    class UserNameUtils implements UserRigorOptions
    {
        public function getCanonical(string $name, string $validate = self::RIGOR_VALID): string|false {}
    }

}

namespace MediaWiki\Session {

    class Session
    {
        public function get(string $key, mixed $default = null): mixed {}
        public function set(string $key, mixed $value): void {}
        public function remove(string $key): void {}
        public function shouldRememberUser(): bool {}
        public function getProvider(): SessionProvider {}
        public function getUser(): \MediaWiki\User\User {}
    }

    abstract class SessionProvider
    {
        public function getRememberUserDuration(): ?int {}
    }

    class BotPasswordSessionProvider extends SessionProvider {}

}

namespace MediaWiki\Api {

    abstract class ApiBase
    {
        public function getModuleName(): string {}
        public function getRequest(): \MediaWiki\Request\WebRequest {}
        public function getUser(): \MediaWiki\User\User {}
        public function getAuthority(): \MediaWiki\Permissions\Authority {}

        /**
         * @param array<string, mixed>|bool $options
         * @return array<string, mixed>
         */
        public function extractRequestParams(array|bool $options = []): array {}
    }

    abstract class ApiQueryBase extends ApiBase {}

    class ApiQuerySiteinfo extends ApiQueryBase {}

    class ApiMain extends ApiBase
    {
        public function __construct(\MediaWiki\Context\IContextSource|\MediaWiki\Request\WebRequest|null $context = null) {}
        public function getRequest(): \MediaWiki\Request\WebRequest {}
        public function getUser(): \MediaWiki\User\User {}
        public function execute(): void {}
        public function getResult(): ApiResult {}
    }

    class ApiResult
    {
        /** @return mixed[] */
        public function getResultData(): array {}
    }

    class ApiLogin extends ApiBase {}

    class ApiUsageException extends \Exception
    {
        /**
         * @param mixed[]|null $data
         */
        public static function newWithMessage(?ApiBase $module, mixed $msg, ?string $code = null, ?array $data = null, int $httpCode = 0, ?\Throwable $previous = null): static {}
    }

}

namespace MediaWiki\Api\Hook {

    interface APIAfterExecuteHook
    {
        /**
         * @param \MediaWiki\Api\ApiBase $module
         * @return bool|void
         */
        public function onAPIAfterExecute($module);
    }

}

namespace MediaWiki\Actions {

    class ActionEntryPoint {}

}

namespace MediaWiki\Logging {

    class ManualLogEntry
    {
        public function __construct(string $type, string $subtype) {}
        public function setPerformer(\MediaWiki\User\User $performer): void {}
        public function setTarget(\MediaWiki\Title\Title $target): void {}
        public function setComment(string $comment): void {}

        /**
         * @param array<string, mixed> $parameters
         */
        public function setParameters(array $parameters): void {}
        public function insert(): int {}
        public function publish(int $newId, string $to = 'rcandudp'): void {}
    }

}

namespace MediaWiki\Logger {

    class LoggerFactory
    {
        public static function getInstance(string $channel): \Psr\Log\LoggerInterface {}
    }

}

namespace MediaWiki\Message {

    class Message implements \Wikimedia\Message\MessageSpecifier
    {
        public function getKey(): string {}
        public function inContentLanguage(): self {}
        public function text(): string {}
        public function exists(): bool {}
        public function escaped(): string {}
        public static function plaintextParam(string $plaintext): mixed {}
    }

}

namespace MediaWiki\Language {

    class Language
    {
        public function getHtmlCode(): string {}
        public function getCode(): string {}
    }

    class RawMessage extends \MediaWiki\Message\Message
    {
        /**
         * @param mixed[] $params
         */
        public function __construct(string $text, array $params = []) {}
    }

}

namespace MediaWiki\HTMLForm {

    class HTMLForm
    {
        public function getOutput(): \MediaWiki\Output\OutputPage {}
        public function getLanguage(): \MediaWiki\Language\Language {}
    }

    abstract class HTMLFormField
    {
        /**
         * @var string
         */
        protected $mName;

        public ?HTMLForm $mParent = null;

        /**
         * @param array<string, mixed> $params
         */
        public function __construct($params) {}

        /**
         * @param mixed $value
         * @return string
         */
        abstract public function getInputHTML($value);
    }

}

namespace MediaWiki\Auth {

    class AuthManager
    {
        public const ACTION_LOGIN = 'login';

        public function getRequest(): \MediaWiki\Request\WebRequest {}
        public function getAuthenticationSessionData(string $key, mixed $default = null): mixed {}
        public function setAuthenticationSessionData(string $key, mixed $data): void {}
        public function removeAuthenticationSessionData(?string $key): void {}
    }

    abstract class AuthenticationRequest
    {
        public const OPTIONAL = 0;
        public const REQUIRED = 1;
        public const PRIMARY_REQUIRED = 2;

        public int $required = self::REQUIRED;

        public ?string $username = null;

        /**
         * @return array<string, array<string, mixed>>
         */
        abstract public function getFieldInfo();

        /**
         * @template T of AuthenticationRequest
         * @param AuthenticationRequest[] $reqs
         * @param class-string<T> $class
         * @return T|null
         */
        public static function getRequestByClass(array $reqs, string $class, bool $allowSubclasses = false) {}
    }

    class PasswordAuthenticationRequest extends AuthenticationRequest
    {
        public ?string $password = null;

        /**
         * @return array<string, array<string, mixed>>
         */
        public function getFieldInfo() {}
    }

    class AuthenticationResponse
    {
        public const PASS = 'PASS';
        public const FAIL = 'FAIL';
        public const ABSTAIN = 'ABSTAIN';

        public string $status;

        public static function newPass(?string $username = null): self {}
        /**
         * @param string[] $failReasons
         */
        public static function newFail(\MediaWiki\Message\Message $msg, array $failReasons = []): self {}
        public static function newAbstain(): self {}
    }

    interface PrimaryAuthenticationProvider
    {
        public const TYPE_CREATE = 'create';
        public const TYPE_LINK = 'link';
        public const TYPE_NONE = 'none';
    }

    abstract class AbstractPrimaryAuthenticationProvider implements PrimaryAuthenticationProvider
    {
        protected \Psr\Log\LoggerInterface $logger;

        protected AuthManager $manager;

        protected \MediaWiki\User\UserNameUtils $userNameUtils;

        public function getUniqueId(): string {}
    }

}

namespace MediaWiki\Auth\Hook {

    interface AuthManagerLoginAuthenticateAuditHook
    {
        /**
         * @param \MediaWiki\Auth\AuthenticationResponse $response
         * @param \MediaWiki\User\User|null $user
         * @param string|null $username
         * @param string[] $extraData
         * @return bool|void
         */
        public function onAuthManagerLoginAuthenticateAudit($response, $user, $username, $extraData);
    }

}

namespace MediaWiki\SpecialPage {

    class SpecialPage
    {
        public function getName(): string {}
        public function getUser(): \MediaWiki\User\User {}
        public function getAuthority(): \MediaWiki\Permissions\Authority {}
    }

}

namespace MediaWiki\SpecialPage\Hook {

    interface AuthChangeFormFieldsHook
    {
        /**
         * @param \MediaWiki\Auth\AuthenticationRequest[] $requests
         * @param array<string, array<string, mixed>> $fieldInfo
         * @param array<string, array<string, mixed>> $formDescriptor
         * @param string $action
         * @return bool|void
         */
        public function onAuthChangeFormFields($requests, $fieldInfo, &$formDescriptor, $action);
    }

    interface SpecialPageBeforeExecuteHook
    {
        /**
         * @param \MediaWiki\SpecialPage\SpecialPage $special
         * @param string|null $subPage
         * @return bool|void
         */
        public function onSpecialPageBeforeExecute($special, $subPage);
    }

}

namespace OOUI {

    class ButtonInputWidget
    {
        /**
         * @param array<string, mixed> $config
         */
        public function __construct(array $config = []) {}
    }

}

namespace MediaWiki\Skin {

    class SkinTemplate
    {
        /** @var string */
        public $skinname;
        /** @var string */
        public $stylename;
        /** @var string */
        public $template;

        /** @param array<string, mixed>|string|null $options */
        public function __construct(array|string|null $options = null) {}
        public function initPage(\MediaWiki\Output\OutputPage $out): void {}
        /** @param mixed $classname @param mixed $repository @param mixed $cache_dir @return mixed */
        public function setupTemplate(mixed $classname, mixed $repository = false, mixed $cache_dir = false): mixed {}
        public function getUser(): \MediaWiki\User\User {}
        public function getTitle(): \MediaWiki\Title\Title {}
        public function getRelevantTitle(): \MediaWiki\Title\Title {}
        /** @return array<string, mixed> */
        public function getFooterIcons(): array {}
        /** @param array<string, mixed> $icon */
        public function makeFooterIcon(array $icon): string {}
        public function getOutput(): \MediaWiki\Output\OutputPage {}
        /**
         * @param array<string, array<string, mixed>> $urls
         * @return array<string, array<string, mixed>>
         */
        public function getPersonalToolsForMakeListItem(array $urls, bool $applyClassesToListItems = false): array {}
    }

    class BaseTemplate
    {
        /** @var array<string, mixed> */
        public array $data;
        public \MediaWiki\Config\Config $config;

        public function getSkin(): SkinTemplate {}
        public function html(string $key): void {}
        public function text(string $key): void {}
        public function getMsg(string $name, mixed ...$params): \MediaWiki\Message\Message {}
        /** @param array<string, mixed> $val */
        public function makeListItem(string $key, array $val): string {}
        /** @param array<string, mixed> $options */
        public function makeSearchInput(array $options = []): string {}
        /** @param array<string, mixed> $options */
        public function makeSearchButton(string $mode, array $options = []): string {}
        /** @return array<string, array<int, string>> */
        public function getFooterLinks(): array {}
        public function get(string $key): mixed {}
        public function getIndicators(): string {}
    }

}

namespace MediaWiki\Page {

    class WikiPage
    {
        public function getTitle(): \MediaWiki\Title\Title {}
        public function getContent(): ?\MediaWiki\Content\Content {}
        public function getId(): int {}
    }

}

namespace MediaWiki\Registration {

    class ExtensionRegistry
    {
        public static function getInstance(): self {}
        public function isLoaded(string $name): bool {}
    }

}

namespace MediaWiki\Status {

    class Status extends \StatusValue {}

}

namespace MediaWiki\FileRepo {

    class RepoGroup
    {
        public function findFile(\MediaWiki\Title\Title|string $title): \MediaWiki\FileRepo\File\File|false {}
    }

}

namespace MediaWiki\FileRepo\File {

    class File
    {
        public function getMimeType(): string {}
        public function getWidth(): int {}
        public function getHeight(): int {}
        public function exists(): bool {}
    }

}

namespace Wikimedia\AtEase {

    class AtEase
    {
        public static function suppressWarnings(bool $end = false): void {}
        public static function restoreWarnings(bool $end = false): void {}
    }

}
