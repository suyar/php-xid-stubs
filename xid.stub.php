<?php

declare(strict_types=1);

namespace Xid;

/** Immutable 12-byte ID provided by ext-xid. Use a factory to create an ID. */
final class Id implements \Stringable, \JsonSerializable
{
    private function __construct() {}

    /**
     * Generate an ID using the shared process counter.
     *
     * @param int|null $unixSeconds Current Unix second for null, otherwise the low 32 bits.
     * @throws \ValueError If the machine ID or container mode setting is invalid.
     * @throws \Error If container mode cannot read the hostname.
     * @throws \Random\RandomException If generator initialization cannot obtain random bytes.
     */
    public static function generate(?int $unixSeconds = null): Id {}

    /**
     * Generate the 20-character encoding directly, sharing the counter with generate().
     *
     * @param int|null $unixSeconds Current Unix second for null, otherwise the low 32 bits.
     * @return non-empty-string
     * @throws \ValueError If the machine ID or container mode setting is invalid.
     * @throws \Error If container mode cannot read the hostname.
     * @throws \Random\RandomException If generator initialization cannot obtain random bytes.
     */
    public static function generateString(?int $unixSeconds = null): string {}

    /**
     * Parse a 20-character ID encoded with the lowercase base32hex alphabet.
     * @throws \ValueError If the text is not canonical.
     */
    public static function fromString(string $text): Id {}

    /**
     * Map null to the all-zero ID.
     * @throws \ValueError If a non-null value is not a canonical XID.
     */
    public static function fromNullableString(?string $text): Id {}

    /**
     * Decode a JSON string or JSON null.
     * @throws \JsonException If the input is invalid JSON.
     * @throws \ValueError If the decoded value is neither an XID string nor null.
     */
    public static function fromJson(string $json): Id {}

    /**
     * Parse one binary ID, including embedded NUL bytes.
     * @throws \ValueError Unless the binary input is exactly 12 bytes.
     */
    public static function fromBytes(string $bytes): Id {}

    /**
     * @return non-empty-string The 20-character canonical encoding.
     * @throws \ValueError Unless the binary input is exactly 12 bytes.
     */
    public static function bytesToString(string $bytes): string {}

    /**
     * @return non-empty-string The raw 12 bytes, including any NULs.
     * @throws \ValueError If the text is not a canonical lowercase base32hex XID.
     */
    public static function stringToBytes(string $text): string {}

    /**
     * Create an independent object for each consecutive 12-byte record.
     * @return list<Id>
     * @throws \ValueError If the bytes cannot be split into a list of whole IDs.
     */
    public static function bytesToIds(string $bytes): array {}

    /**
     * Encode a packed sequence of 12-byte IDs in input order.
     * @return list<non-empty-string>
     * @throws \ValueError If the bytes cannot be split into a list of whole IDs.
     */
    public static function bytesToStrings(string $bytes): array {}

    /**
     * Pack a list of canonical text IDs into consecutive 12-byte records.
     * @param list<string> $texts
     * @throws \ValueError If the array is not a list or an ID is invalid.
     * @throws \TypeError If an element is not a string.
     */
    public static function stringsToBytes(array $texts): string {}

    /** The all-zero ID. */
    public static function nil(): Id {}

    /** @return non-empty-string The raw 12 bytes, including any NULs. */
    public function bytes(): string {}

    /** @return non-empty-string The 20-character canonical encoding. */
    public function __toString(): string {}

    /** @return non-empty-string|null The canonical text, or null for the all-zero ID. */
    public function toNullableString(): ?string {}

    /** @return non-empty-string|null The same value as toNullableString(). */
    public function jsonSerialize(): ?string {}

    /** @return int<0, 4294967295> Unix seconds. */
    public function timestamp(): int {}

    /** The timestamp in UTC, with second precision. */
    public function toDateTime(): \DateTimeImmutable {}

    /** @return non-empty-string The three raw machine identifier bytes. */
    public function machine(): string {}

    /** @return int<0, 65535> The effective PID encoded in the ID. */
    public function pid(): int {}

    /** @return int<0, 16777215> The 24-bit counter. */
    public function counter(): int {}

    /** Whether all 12 bytes are zero. */
    public function isNil(): bool {}

    /** Alias of isNil(). */
    public function isZero(): bool {}

    /** @return -1|0|1 Lexicographic ordering of the raw bytes. */
    public function compare(Id $other): int {}
}
