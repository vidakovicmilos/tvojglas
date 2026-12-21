<?php

namespace App\Models;

use CodeIgniter\Model;

class PollOptionModel extends Model
{
    protected $table      = 'poll_options';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = ['pollId', 'optionText'];

    // createdAt gets its default value from the database.
    protected $useTimestamps = false;

    /**
     * Options of the given polls, each with its number of votes ('votes').
     * One query for all polls, so the home page does not run a query per card.
     */
    public function withVoteCounts(array $pollIds): array
    {
        if ($pollIds === []) {
            return [];
        }

        return $this->select('poll_options.id, poll_options.pollId, poll_options.optionText, COUNT(poll_votes.id) AS votes')
            ->join('poll_votes', 'poll_votes.optionId = poll_options.id', 'left')
            ->whereIn('poll_options.pollId', $pollIds)
            ->groupBy(['poll_options.id', 'poll_options.pollId', 'poll_options.optionText'])
            ->orderBy('poll_options.id', 'ASC')
            ->findAll();
    }
}
