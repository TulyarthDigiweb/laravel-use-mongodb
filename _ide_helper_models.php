<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property mixed $id 4 occurrences
 * @property \Illuminate\Support\Carbon|null $created_at 4 occurrences
 * @property string|null $from_date 4 occurrences
 * @property string|null $leave_id 4 occurrences
 * @property string|null $reason 4 occurrences
 * @property string|null $status 4 occurrences
 * @property string|null $to_date 4 occurrences
 * @property \Illuminate\Support\Carbon|null $updated_at 4 occurrences
 * @property string|null $user_id 4 occurrences
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave addHybridHas(\Illuminate\Database\Eloquent\Relations\Relation $relation, string $operator = '>=', string $count = 1, string $boolean = 'and', ?\Closure $callback = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave aggregate($function = null, $columns = [])
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave getConnection()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave insert(array $values)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave insertGetId(array $values, $sequence = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave newModelQuery()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave newQuery()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave query()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave raw($value = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave search(\MongoDB\Builder\Type\SearchOperatorInterface|array $operator, ?string $index = null, ?array $highlight = null, ?bool $concurrent = null, ?string $count = null, ?string $searchAfter = null, ?string $searchBefore = null, ?bool $scoreDetails = null, ?array $sort = null, ?bool $returnStoredSource = null, ?array $tracking = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave vectorSearch(string $index, string $path, array $queryVector, int $limit, bool $exact = false, \MongoDB\Builder\Type\QueryInterface|array $filter = [], ?int $numCandidates = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave whereCreatedAt($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave whereFromDate($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave whereId($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave whereLeaveId($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave whereReason($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave whereStatus($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave whereToDate($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave whereUpdatedAt($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Leave whereUserId($value)
 */
	class Leave extends \Eloquent {}
}

namespace App\Models{
/**
 * @property mixed $id 2 occurrences
 * @property \Illuminate\Support\Carbon|null $created_at 2 occurrences
 * @property string|null $email 2 occurrences
 * @property string|null $name 2 occurrences
 * @property \Illuminate\Support\Carbon|null $updated_at 2 occurrences
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User addHybridHas(\Illuminate\Database\Eloquent\Relations\Relation $relation, string $operator = '>=', string $count = 1, string $boolean = 'and', ?\Closure $callback = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User aggregate($function = null, $columns = [])
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User getConnection()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User insert(array $values)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User insertGetId(array $values, $sequence = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User newModelQuery()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User newQuery()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User query()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User raw($value = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User search(\MongoDB\Builder\Type\SearchOperatorInterface|array $operator, ?string $index = null, ?array $highlight = null, ?bool $concurrent = null, ?string $count = null, ?string $searchAfter = null, ?string $searchBefore = null, ?bool $scoreDetails = null, ?array $sort = null, ?bool $returnStoredSource = null, ?array $tracking = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User vectorSearch(string $index, string $path, array $queryVector, int $limit, bool $exact = false, \MongoDB\Builder\Type\QueryInterface|array $filter = [], ?int $numCandidates = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User whereId($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User whereName($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

