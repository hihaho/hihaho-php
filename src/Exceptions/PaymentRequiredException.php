<?php declare(strict_types=1);

namespace Hihaho\Sdk\Exceptions;

/**
 * 402: the account has no prepaid videos left, so it cannot publish another video. The message is the
 * reason from the API.
 */
final class PaymentRequiredException extends HttpException {}
