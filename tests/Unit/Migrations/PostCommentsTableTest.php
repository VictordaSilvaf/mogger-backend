<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

it('creates post comments with a self-referential parent foreign key', function (): void {
    expect(Schema::hasTable('post_comments'))->toBeTrue()
        ->and(Schema::hasColumns('post_comments', [
            'id',
            'analysis_id',
            'user_id',
            'body',
            'parent_id',
            'like_count',
            'deleted_at',
        ]))->toBeTrue();

    $parent = collect(Schema::getForeignKeys('post_comments'))->first(
        fn (array $foreignKey): bool => in_array('parent_id', $foreignKey['columns'], true),
    );

    expect($parent)->not->toBeNull()
        ->and($parent['foreign_table'])->toBe('post_comments')
        ->and($parent['foreign_columns'])->toBe(['id'])
        ->and($parent['on_delete'])->toBe('cascade');
});
