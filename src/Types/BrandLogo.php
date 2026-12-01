<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BrandLogo, as Mailset answers it. */
final class BrandLogo implements \JsonSerializable
{
    public function __construct(
        public readonly string $name,
        public readonly ?BrandLogoLogo $logo,
        public readonly ?BrandLogoCertificate $certificate,
        public readonly BrandLogoRecord $record,
        public readonly BrandLogoDmarc $dmarc,
        /**
         * @var list<BrandLogoProvider>
         */
        public readonly array $providers,
        /** Why DNS couldn’t be read just now. */
        public readonly ?string $problem,
    ) {
    }

    /**
     * Reads it from Mailset's JSON, decoded as arrays. An unknown field is
     * ignored and a missing optional one is null.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: Wire::string($data['name'] ?? null),
            logo: isset($data['logo']) ? BrandLogoLogo::fromArray(Wire::object($data['logo'])) : null,
            certificate: isset($data['certificate']) ? BrandLogoCertificate::fromArray(Wire::object($data['certificate'])) : null,
            record: BrandLogoRecord::fromArray(Wire::object($data['record'] ?? null)),
            dmarc: BrandLogoDmarc::fromArray(Wire::object($data['dmarc'] ?? null)),
            providers: Wire::list($data['providers'] ?? null, static fn (mixed $value) => BrandLogoProvider::fromArray(Wire::object($value))),
            problem: isset($data['problem']) ? Wire::string($data['problem']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'name' => $this->name,
            'logo' => $this->logo,
            'certificate' => $this->certificate,
            'record' => $this->record,
            'dmarc' => $this->dmarc,
            'providers' => $this->providers,
            'problem' => $this->problem,
        ];

        return (object) $out;
    }

    /**
     * The answer as plain arrays, with the API's own field names.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Wire::toArray($this);
    }
}
