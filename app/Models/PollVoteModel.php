<?php

namespace App\Models;

use CodeIgniter\Model;

class PollVoteModel extends Model
{
    protected $table      = 'poll_votes';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = ['pollId', 'optionId', 'userId'];

    // votedAt gets its default value from the database.
    protected $useTimestamps = false;
}
