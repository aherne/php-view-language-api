<?php

namespace Lucinda\Templating\Exceptions;

/**
 * Captures an enabled PHP warning raised while executing a template.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class ExecutionException extends \ErrorException
{
}
