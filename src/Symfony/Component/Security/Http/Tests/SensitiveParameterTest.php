<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\Security\Http\Tests;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Http\AccessToken\OAuth2\Oauth2TokenHandler;
use Symfony\Component\Security\Http\Authenticator\Oidc\OidcClient;
use Symfony\Component\Security\Http\Authenticator\Oidc\OidcClientInterface;
use Symfony\Component\Security\Http\Authenticator\OidcLoginAuthenticator;

class SensitiveParameterTest extends TestCase
{
    public function testAccessTokenIsMarkedAsSensitive()
    {
        $methodsByClass = [
            OidcClientInterface::class => ['fetchUserInfo'],
            OidcClient::class => ['fetchUserInfo'],
            OidcLoginAuthenticator::class => ['fetchUserClaims'],
            Oauth2TokenHandler::class => ['introspect', 'requestIntrospection'],
        ];

        foreach ($methodsByClass as $class => $methods) {
            foreach ($methods as $method) {
                $parameter = new \ReflectionParameter([$class, $method], 'accessToken');

                $this->assertNotEmpty($parameter->getAttributes(\SensitiveParameter::class), \sprintf('%s::%s() must redact its access token.', $class, $method));
            }
        }
    }
}
