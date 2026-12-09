#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."
standard=src/WoohooLabs/ruleset.xml
workdir=$(mktemp -d)
trap 'rm -f "$workdir/Example.php"; rmdir "$workdir"' EXIT

write_example() {
    cat <<PHP
<?php

namespace Tests;

class Example
{
    public function __construct$1
    }
}
PHP
}

check_promotion() {
    local file="$workdir/Example.php"
    write_example "($1)
    {" > "$file"

    vendor/bin/phpcbf --standard="$standard" "$file"
    write_example "(
$2
    ) {" | diff -u - "$file"
    vendor/bin/phpcs --standard="$standard" "$file"
}

check_promotion 'public int $id' '        public int $id'
check_promotion 'string $name, private readonly bool $enabled = true' '        string $name,
        private readonly bool $enabled = true'
check_promotion '#[Map("a", "b")] protected string $name' '        #[Map("a", "b")] protected string $name'

write_example '(string $name, bool $enabled = true)
    {' | vendor/bin/phpcs --standard="$standard" --stdin-path=Example.php -
