<?php
/**
 * Piwik - free/libre analytics platform
 *
 * @link http://piwik.org
 * @license http://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 *
 */
namespace Piwik\Plugins\LoginTokenAuth;

use Exception;
use Piwik\Common;
use Piwik\Piwik;
use Piwik\Session;
use Piwik\Url;
use Piwik\Plugins\UsersManager\Model AS UsersModel;

class Controller extends \Piwik\Plugins\Login\Controller
{
    /**
     * token_auth login
     *
     * @throws \Exception
     * @return void
     */
    function logme()
    {
        $tokenAuth = Common::getRequestVar('token_auth', null, 'string');

        $model = new UsersModel();
        $user = $model->getUserByTokenAuth($tokenAuth);
        if (!$user) {
            throw new Exception(Piwik::translate('Login_InvalidOrExpiredToken'));
        }

        if (Piwik::hasTheUserSuperUserAccess($user['login'])) {
            throw new Exception(Piwik::translate('Login_ExceptionInvalidSuperUserAccessAuthenticationMethod', array("logme")));
        }

        // Matomo 6 does not start a session for requests carrying a (non-session) token_auth,
        // so start it here, otherwise the login below is never stored
        Session::start();

        // authenticate with login + token (Auth::authenticateWithLoginAndToken) and start the session
        $this->auth->setLogin($user['login']);
        $this->auth->setPassword(null);
        $this->auth->setTokenAuth($tokenAuth);
        $this->sessionInitializer->initSession($this->auth); // throws on failure

        $currentUrl = 'index.php';
        if ($this->idSite) {
            $currentUrl .= '?idSite=' . $this->idSite;
        }

        $urlToRedirect = Common::getRequestVar('url', $currentUrl, 'string');
        $urlToRedirect = Common::unsanitizeInputValue($urlToRedirect);

        // only redirect to relative URLs or trusted hosts
        $parsedUrl = parse_url($urlToRedirect);
        if (
            false === $parsedUrl
            || str_starts_with($urlToRedirect, '//')
            || (!empty($parsedUrl['scheme']) && !in_array(strtolower($parsedUrl['scheme']), ['http', 'https'], true))
            || (!empty($parsedUrl['scheme']) && empty($parsedUrl['host']))
            || (!empty($parsedUrl['host']) && !Url::isValidHost($parsedUrl['host']))
        ) {
            $urlToRedirect = $currentUrl;
        }

        Url::redirectToUrl($urlToRedirect);
    }
}
