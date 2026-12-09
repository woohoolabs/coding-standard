<?php

declare(strict_types=1);

namespace WoohooLabs\Sniffs\Classes;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Util\Tokens;

use function array_column;
use function strcasecmp;

use const T_FUNCTION;

final class PromotedConstructorSniff implements Sniff
{
    public function register(): array
    {
        return [T_FUNCTION];
    }

    public function process(File $phpcsFile, int $stackPtr): void
    {
        if (strcasecmp((string) $phpcsFile->getDeclarationName($stackPtr), "__construct") !== 0) {
            return;
        }

        $parameters = $phpcsFile->getMethodParameters($stackPtr);
        if (array_column($parameters, "property_visibility") === []) {
            return;
        }

        $tokens = $phpcsFile->getTokens();
        $open = $tokens[$stackPtr]["parenthesis_opener"];
        $first = $phpcsFile->findNext(Tokens::$emptyTokens, $open + 1, $tokens[$stackPtr]["parenthesis_closer"], true);
        if ($first === false || $tokens[$first]["line"] !== $tokens[$open]["line"]) {
            return;
        }

        $message = "Constructors with promoted properties must declare each parameter on its own line.";
        if ($phpcsFile->addFixableError($message, $stackPtr, "SingleLine")) {
            // PSR-12 handles indentation and the remaining parameters once the declaration is multiline.
            $phpcsFile->fixer->addNewline($open);
        }
    }
}
