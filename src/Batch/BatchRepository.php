<?php

/**
 * This file is part of ILIAS, a powerful learning management system
 * published by ILIAS open source e-Learning e.V.
 *
 * ILIAS is licensed with the GPL-3.0,
 * see https://www.gnu.org/licenses/gpl-3.0.en.html
 * You should have received a copy of said license along with the
 * source code, too.
 *
 * If this is not the case or you just want to try ILIAS, you'll find
 * us at:
 * https://www.ilias.de
 * https://github.com/ILIAS-eLearning
 */

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Batch;

use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Token\Token;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class BatchRepository
{
    public const TABLE_NAME = 'srcr_batch';
    public const TABLE_NAME_ASSIGNMENT = 'srcr_batch_assignment';
    /**
     * @var \ilDBInterface
     */
    private $db;

    public function __construct()
    {
        $container = Container::getInstance();
        $this->db = $container->dic()->database();
    }

    public function getNextBatch(): int
    {
        $res = $this->db->query('SELECT MAX(id)+1 AS next_batch FROM ' . self::TABLE_NAME);
        $data = $this->db->fetchAssoc($res);
        return (int) $data['next_batch'];
    }

    public function getBatchNamesAsArray(): array
    {
        $res = $this->db->query('SELECT id, title FROM ' . self::TABLE_NAME);
        $data = $this->db->fetchAll($res);
        $result = [];
        foreach ($data as $row) {
            $result[(int) $row['id']] = $row['title'] ?? '';
        }
        return $result;
    }

    public function has(int $id): bool
    {
        $res = $this->db->queryF(
            'SELECT * FROM ' . self::TABLE_NAME . ' WHERE id = %s',
            ['integer'],
            [$id]
        );
        return $this->db->numRows($res) > 0;
    }

    public function assign(Token $token, Batch $batch): void
    {
        $this->db->insert(self::TABLE_NAME_ASSIGNMENT, [
            'token_id' => ['integer', $token->getId()],
            'batch_id' => ['integer', $batch->getId()]
        ]);
    }

    public function diverst(Token $token): void
    {
        $this->db->manipulateF(
            'DELETE FROM ' . self::TABLE_NAME_ASSIGNMENT . ' WHERE token_id = %s',
            ['integer'],
            [$token->getId()]
        );
    }

    public function getById(int $id): ?Batch
    {
        $res = $this->db->queryF(
            'SELECT * FROM ' . self::TABLE_NAME . ' WHERE id = %s',
            ['integer'],
            [$id]
        );
        $data = $this->db->fetchAssoc($res);
        if (empty($data)) {
            return null;
        }
        return $this->fromDbRow($data);
    }

    public function getAll(): \Generator
    {
        $res = $this->db->query('SELECT * FROM ' . self::TABLE_NAME);
        while ($row = $this->db->fetchAssoc($res)) {
            yield $this->fromDbRow($row);
        }
    }

    public function store(Batch $batch): Batch
    {
        if ($batch->getId() === null) {
            return $this->insert($batch);
        }

        return $this->update($batch);
    }

    private function insert(Batch $batch): Batch
    {
        $next_id = (int) $this->db->nextId(self::TABLE_NAME);
        $this->db->insert(self::TABLE_NAME, [
            'id' => ['integer', $next_id],
            'title' => ['text', $batch->getTitle()],
            'context' => ['integer', $batch->getContext()]
        ]);
        return $batch->withId($next_id);
    }

    private function update(Batch $batch): Batch
    {
        $this->db->update(self::TABLE_NAME, [
            'title' => ['text', $batch->getTitle()],
            'context' => ['integer', $batch->getContext()]
        ], [
            'id' => ['integer', $batch->getId()]
        ]);
        return $batch;
    }

    public function createNext(
        ?string $title = null,
        ?int $context = Batch::CONTEXT_ADMINISTRATION
    ): Batch {
        $title = $title === '' ? null : $title;
        return $this->store(
            new Batch(
                null,
                $title ?? 'Batch ' . $this->getNextBatch(),
                $context
            )
        );
    }

    private function fromDbRow(array $row): Batch
    {
        return new Batch(
            (int) $row['id'],
            $row['title'],
            (int) $row['context']
        );
    }
}
