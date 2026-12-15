<?php

declare(strict_types=1);

namespace Yiisoft\Auth\Debug;

use Yiisoft\Auth\IdentityInterface;
use Yiisoft\Yii\Debug\Collector\CollectorTrait;
use Yiisoft\Yii\Debug\Collector\SummaryCollectorInterface;

use function count;
use function is_array;

final class IdentityCollector implements SummaryCollectorInterface
{
    use CollectorTrait;

    /**
     * @var list<array{id: string|null, class: class-string<IdentityInterface>}>
     */
    private array $identities = [];

    /**
     * @return list<array{id: string|null, class: class-string<IdentityInterface>}>
     */
    public function getCollected(): array
    {
        if (!$this->isActive()) {
            return [];
        }
        return $this->identities;
    }

    public function collect(?IdentityInterface $identity): void
    {
        if (!$this->isActive()) {
            return;
        }

        if ($identity === null) {
            return;
        }

        $this->identities[] = [
            'id' => $identity->getId(),
            'class' => $identity::class,
        ];
    }

    /**
     * @return array{lastId: string|null, total: int}|array{}
     */
    public function getSummary(): array
    {
        if (!$this->isActive()) {
            return [];
        }
        $lastIdentity = end($this->identities);
        return [
            'lastId' => is_array($lastIdentity) ? $lastIdentity['id'] : null,
            'total' => count($this->identities),
        ];
    }

    private function reset(): void
    {
        $this->identities = [];
    }
}
