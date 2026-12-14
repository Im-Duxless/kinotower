<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\User;

test('a film relates to its category, country, review and rating', function () {
    $country = Country::factory()->create();
    $film = $country->films()->create([
        'name' => 'Test film',
        'duration' => 90,
        'year_of_issue' => 2026,
        'age' => 12,
        'link_video' => 'https://example.test/film',
    ]);
    $parent = Category::factory()->create();
    $category = Category::factory()->for($parent, 'parent')->create();
    $film->categories()->attach($category);

    $viewer = User::factory()->create();
    $review = $film->reviews()->create(['user_id' => $viewer->id, 'message' => 'Test review']);
    $rating = $viewer->ratings()->create(['film_id' => $film->id, 'ball' => 8]);

    expect($film->country->is($country))->toBeTrue()
        ->and($category->parent->is($parent))->toBeTrue()
        ->and($film->categories()->first()->is($category))->toBeTrue()
        ->and($category->films()->first()->is($film))->toBeTrue()
        ->and($viewer->reviews()->first()->is($review))->toBeTrue()
        ->and($film->ratings()->first()->is($rating))->toBeTrue();

    $review->delete();
    $category->delete();
    $film->delete();
    $viewer->delete();

    $this->assertSoftDeleted($review);
    $this->assertSoftDeleted($category);
    $this->assertSoftDeleted($film);
    $this->assertSoftDeleted($viewer);
});
