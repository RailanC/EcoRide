<?php

namespace App\Service;

use MongoDB\BSON\UTCDateTime;
use MongoDB\Client;
use MongoDB\Collection;
use MongoDB\Driver\Exception\Exception as MongoException;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class ActivityLogger
{
    private Collection $logs;

    public function __construct(
        #[Autowire(env: 'APP_MONGO_URL')] string $url,
        private LoggerInterface $logger,
    ) {
        $this->logs = (new Client($url, ['serverSelectionTimeoutMS' => 2000]))
            ->selectCollection('ecoride', 'activity_logs');
    }

    public function log(string $action, ?int $userId, array $details = []): void
    {
        try {
            $this->logs->insertOne([
                'action' => $action,
                'userId' => $userId,
                'details' => $details,
                'createdAt' => new UTCDateTime(),
            ]);
        } catch (MongoException $e) {
            $this->logger->error($e->getMessage());
        }
    }

    public function latest(int $limit = 50): array
    {
        return $this->logs->find([], [
            'sort' => ['createdAt' => -1],
            'limit' => $limit,
        ])->toArray();
    }
}