<?php

namespace App\Models;

use CodeIgniter\Model;

class PollModel extends Model
{
    protected $table      = 'polls';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = ['title', 'description', 'status', 'updatedAt'];

    // createdAt and updatedAt get their default value from the database.
    protected $useTimestamps = false;

    /**
     * Adds to each poll its options with real vote counts ('options')
     * and the total number of votes ('totalVotes').
     * Used by both the home page and the poll detail page.
     */
    public function withResults(array $polls): array
    {
        $optionModel = new PollOptionModel();
        $options     = $optionModel->withVoteCounts(array_column($polls, 'id'));

        // Group the options by poll.
        $optionsByPoll = [];

        foreach ($options as $option) {
            $optionsByPoll[$option['pollId']][] = $option;
        }

        foreach ($polls as $i => $poll) {
            $pollOptions = $optionsByPoll[$poll['id']] ?? [];
            $total       = array_sum(array_column($pollOptions, 'votes'));
            $maxVotes    = $pollOptions === [] ? 0 : max(array_column($pollOptions, 'votes'));

            foreach ($pollOptions as $j => $option) {
                $votes = (int) $option['votes'];

                $pollOptions[$j]['votes'] = $votes;
                // Only used for the progress bar width; 0 votes => 0%, never a division by zero.
                $pollOptions[$j]['percent'] = $total > 0 ? (int) round($votes / $total * 100) : 0;
                // No leader while nobody has voted.
                $pollOptions[$j]['isLeading'] = $total > 0 && $votes === (int) $maxVotes;
            }

            $polls[$i]['options']    = $pollOptions;
            $polls[$i]['totalVotes'] = (int) $total;
        }

        return $polls;
    }
}
