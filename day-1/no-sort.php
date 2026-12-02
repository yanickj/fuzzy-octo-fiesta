<?php
// Disclaimer:
// I had help from AI here. I asked yes/no this can task can be done in one loop.  It said it could.
//
// When I got stuck on something it asked me questions or suggested cases to trace, which helped steer me towards
// the solution faster than I would have gotten on my own.
//
// I asked the agent if the disclaimer is accurate:
// Yes, it’s fair and accurately describes my help. You came up with the approach and wrote the code; I helped you reason through it.

class Bucket {
    private int $id;

    private ?Bucket $prev = null;
    private ?Bucket $next = null;

    private array $items = [];

    public function __construct($id)
    {
        $this->id = $id;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function next(): ?Bucket
    {
        return $this->next;
    }

    public function prev(): ?Bucket
    {
        return $this->prev;
    }

    public function setPrev(?Bucket $bucket = null): Bucket
    {
        if ($this->prev !== $bucket) {
            $this->prev = $bucket;
            $bucket?->setNext($this);
        }

        return $this;
    }

    public function setNext(?Bucket $bucket = null): Bucket
    {
        if ($this->next !== $bucket) {
            $this->next = $bucket;
            $bucket?->setPrev($this);
        }

        return $this;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function addItem($id): Bucket
    {
        $this->items[$id] = $id;

        return $this;
    }

    public function removeItem($id): Bucket
    {
        unset($this->items[$id]);

        return $this;
    }
}


/**
 * Doubly linked list of buckets.
 */
class BucketList
{
    private array $buckets = [];

    private ?Bucket $firstBucket = null;

    private ?Bucket $lastBucket = null;

    private array $bucketMap = [];

    public function __construct($filepath)
    {
        $file = new SplFileObject($filepath);
        while ($line = $file->fgets() and !$file->eof()) {
            $id = trim($line);
            // Get the current bucket, or null if the current bucket is zero.
            $currentBucketId = empty($this->bucketMap[$id]) ? 0 : $this->bucketMap[$id];
            $oldBucket = ($currentBucketId !== 0 && $this->hasBucket($currentBucketId))
                ? $this->getBucket($currentBucketId)
                : null;
            $nextBucketId = $currentBucketId + 1;
            // Initialize new bucket if it doesn't exist.
            $newBucket = $this->hasBucket($nextBucketId)
                ? $this->getBucket($nextBucketId)
                : new Bucket($nextBucketId);
            // Fetch the head bucket.
            $head = $this->getFirstBucket();
            // MIGHT NOT NEED THIS.
            if ($head === null) {
                // If there is no head then the new bucket is the head.
                $this->append($newBucket);
            } else if ($head->getId() > $newBucket->getId()) {
                // If the new bucket is less than the head insert it before the head
                $this->prepend($newBucket);
            } else if (!$this->hasBucket($nextBucketId)) {
                // Append it after.
                $this->append($newBucket, $oldBucket);
            }
            // Move the item from the old bucket to the new one.
            if ($oldBucket) {
                $oldBucket->removeItem($id);
                if ($oldBucket->count() < 1) {
                    $this->drop($oldBucket);
                }
            }
            $newBucket->addItem($id);
            $this->bucketMap[$id] = $nextBucketId;
        }
    }

    /**
     * Returns the first bucket in the list.
     */
    public function getFirstBucket(): ?Bucket
    {
        return $this->firstBucket;
    }

    public function getLastBucket(): ?Bucket
    {
        return $this->lastBucket;
    }

    private function hasBucket($id): bool
    {
        return isset($this->buckets[$id]);
    }


    private function getBucket($id)
    {
        return $this->buckets[$id];
    }

    /**
     * Appends a bucket to the end of the list.
     *
     * If a second argument is provided, the new bucket is inserted after the provided bucket.
     */
    private function append(Bucket $newBucket, Bucket $after = null): BucketList
    {
        // Get default tail bucket.
        if ($after === null) {
            $after = $this->lastBucket;
        } else if ($this->firstBucket === $newBucket) {
            // Update the first bucket pointer when we're appending IT to a new head.
            $this->firstBucket = $after;
        }
        // If there is still no after there's no head.
        if ($after === null) {
            $this->firstBucket = $newBucket;
            $this->lastBucket = $newBucket;
        } else {
            // need to get the next neighbor
            $rNeighbor = $after->next();
            $rNeighbor?->setPrev($newBucket);
            $after->setNext($newBucket);
            if ($this->lastBucket === $after) {
                // If after is the last bucket, update the last bucket pointer.
                $this->lastBucket = $newBucket;
            }
        }
        // Track the new bucket.
        $this->addBucket($newBucket);

        return $this;
    }

    /**
     * Prepend a bucket to the list.
     *
     * If a second argument is provided, the new bucket is inserted before the provided bucket.
     */
    private function prepend(Bucket $newBucket, ?Bucket $before = null): void
    {
        if ($before === null) {
            $before = $this->firstBucket;
        }
        // Have to add the bucket before we append it because we're flipping the new bucket argument for
        // append.
        $this->addBucket($newBucket);
        ($before === null)
            ? $this->append($newBucket)
            : $this->append($before, $newBucket);
    }

    private function drop(Bucket $bucket): void
    {
        // Link neighbors
        $bucket->next()?->setPrev($bucket->prev());
        $bucket->prev()?->setNext($bucket->next());
        // Update the bucket list's first and last buckets if necessary
        if ($bucket === $this->firstBucket) {
            $this->firstBucket = $bucket->next();
        }
        if ($bucket === $this->lastBucket) {
            $this->lastBucket = $bucket->prev();
        }

        unset($this->buckets[$bucket->getId()]);

    }

    private function addBucket(Bucket $bucket): void
    {
        if (!$this->hasBucket($bucket->getId())) {
            $this->buckets[$bucket->getId()] = $bucket;
        }
    }
}


$bucketList = new BucketList('./day-01-input.txt');


$multiples = [];
// most common...
$start = $bucketList->getLastBucket();
while (count($multiples) < 3) {
    $multiples += $start->getItems();
    $start = $start->prev();
}

print 'Most Common: ' . array_product(array_slice($multiples, 0, 3)) . \PHP_EOL;


// least common...
$multiples = [];
$start = $bucketList->getFirstBucket();
while (count($multiples) < 3) {
    $multiples += $start->getItems();
    $start = $start->next();
}

print 'Least Common: ' . array_product(array_slice($multiples, 0, 3)) . \PHP_EOL;

