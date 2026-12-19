## Changelog

* 6.0.2 - Bugfix for Matomo 6.x
     - Start the session in logme, Matomo 6 does not start one for token_auth requests (login failed when not already logged in)

* 6.0.1 - Bugfix for Matomo 6.x
     - Fix logme failing with "Wrong username and/or password" (Matomo 6 resets the token in authenticateAndRedirect)

* 6.0 - Update for Matomo 6.x
     - Compatibility with Matomo 6.0

* 5.0 - Update for Matomo 5.x
     - Compatibility with Matomo 5.0
     - Improved documentation

* 4.0 - Update for Matomo 4.x
     - Compatibility with Matomo 4.0

* 3.0 - First public release
     - Compatibility with Matomo 3.0