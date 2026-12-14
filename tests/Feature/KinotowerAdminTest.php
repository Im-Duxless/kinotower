<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KinotowerAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sign_in_protects_the_catalog(): void
    {
        $admin = Admin::factory()->create(['password' => 'test-password']);

        $this->get(route('admin.films.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertOk();
        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'test-password',
        ])->assertRedirect(route('admin.films.index'));

        $this->get(route('admin.login'))->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }

    public function test_country_forms_and_deletion_respect_archived_films(): void
    {
        $this->signIn();

        $this->get(route('admin.countries.create'))->assertOk();
        $this->post(route('admin.countries.store'), ['name' => 'Казахстан'])->assertRedirect(route('admin.countries.index'));
        $country = Country::sole();
        $this->get(route('admin.countries.index'))->assertOk()->assertSee('Казахстан');
        $this->get(route('admin.countries.edit', $country))->assertOk();
        $this->put(route('admin.countries.update', $country), ['name' => 'Япония'])->assertRedirect();
        $this->assertDatabaseHas('countries', ['id' => $country->id, 'name' => 'Япония']);

        $film = Film::create($this->filmData($country, 'Закрытая карточка'));
        $film->delete();
        $this->delete(route('admin.countries.destroy', $country))->assertSessionHas('error');
        $this->assertModelExists($country);

        $film->forceDelete();
        $this->delete(route('admin.countries.destroy', $country))->assertSessionHas('success');
        $this->assertModelMissing($country);
    }

    public function test_genre_forms_prevent_cycles_and_detach_deleted_genres(): void
    {
        $this->signIn();
        $this->get(route('admin.categories.create'))->assertOk();
        $this->post(route('admin.categories.store'), ['name' => 'Кино'])->assertRedirect();
        $parent = Category::sole();
        $child = Category::create(['name' => 'Драма', 'parent_id' => $parent->id]);
        $this->get(route('admin.categories.edit', $parent))->assertOk();
        $this->put(route('admin.categories.update', $parent), ['name' => 'Основное кино', 'parent_id' => $child->id])
            ->assertSessionHasErrors('parent_id');
        $this->put(route('admin.categories.update', $parent), ['name' => 'Основное кино'])->assertSessionHasNoErrors();
        $this->get(route('admin.categories.index'))->assertOk()->assertSee('Основное кино');

        $film = Film::create($this->filmData(Country::create(['name' => 'Франция']), 'Драма о кино'));
        $film->categories()->attach($parent);
        $this->delete(route('admin.categories.destroy', $parent))->assertSessionHas('success');
        $this->assertSoftDeleted($parent);
        $this->assertNull($child->fresh()->parent_id);
        $this->assertDatabaseMissing('category_films', ['category_id' => $parent->id]);
    }

    public function test_catalog_filters_pagination_and_film_crud(): void
    {
        $this->signIn();
        $country = Country::create(['name' => 'Казахстан']);
        $otherCountry = Country::create(['name' => 'Япония']);
        $category = Category::create(['name' => 'Драма']);
        $this->get(route('admin.films.create'))->assertOk();
        $this->post(route('admin.films.store'), $this->filmData($country, 'Первый фильм'))->assertRedirect();
        $film = Film::sole();
        $film->categories()->attach($category);

        foreach (range(1, 10) as $index) {
            Film::create($this->filmData($country, "Фильм рубрики $index"))->categories()->attach($category);
        }
        Film::create($this->filmData($country, 'Другой жанр'));
        Film::create($this->filmData($otherCountry, 'Другая страна'))->categories()->attach($category);

        $filters = ['country_id' => $country->id, 'category_id' => $category->id];
        $this->get(route('admin.films.index', $filters))
            ->assertOk()->assertDontSee('Другая страна')->assertDontSee('Другой жанр')
            ->assertSee('country_id='.$country->id.'&category_id='.$category->id.'&page=2');
        $this->get(route('admin.films.index', $filters + ['page' => 2]))->assertOk()->assertSee('Первый фильм');
        $this->get(route('admin.films.index', ['country_id' => [$country->id]]))->assertBadRequest();
        $this->get(route('admin.films.edit', $film))->assertOk();
        $this->put(route('admin.films.update', $film), $this->filmData($country, 'Новое название'))
            ->assertRedirect(route('admin.films.show', $film));
        $this->get(route('admin.films.show', $film))->assertOk()->assertSee('Новое название');
        $this->delete(route('admin.films.destroy', $film))->assertRedirect(route('admin.films.index'));
        $this->get(route('admin.films.show', $film))->assertNotFound();
    }

    public function test_film_genres_are_scoped_and_cannot_be_attached_twice(): void
    {
        $this->signIn();
        $film = Film::create($this->filmData(Country::create(['name' => 'Италия']), 'Фильм'));
        $category = Category::create(['name' => 'Комедия']);
        $other = Category::create(['name' => 'Драма']);
        $archived = Category::create(['name' => 'Удалённый жанр']);
        $archived->delete();

        $this->get(route('admin.films.categories.create', $film))->assertOk()->assertSee('Комедия')->assertDontSee('Удалённый жанр');
        $this->post(route('admin.films.categories.store', $film), ['category_id' => $archived->id])
            ->assertSessionHasErrors('category_id');
        $this->post(route('admin.films.categories.store', $film), ['category_id' => $category->id])->assertRedirect();
        $this->post(route('admin.films.categories.store', $film), ['category_id' => $category->id])->assertRedirect();
        $this->assertDatabaseCount('category_films', 1);
        $this->get(route('admin.films.categories.index', $film))->assertOk()->assertSee('Комедия');
        $this->delete(route('admin.films.categories.destroy', [$film, $other]))->assertNotFound();
        $this->delete(route('admin.films.categories.destroy', [$film, $category]))->assertRedirect();
        $this->assertDatabaseCount('category_films', 0);
    }

    public function test_users_can_be_deleted_and_restored_from_the_deleted_list(): void
    {
        $this->signIn();
        $user = $this->viewer();
        $this->get(route('admin.users.index'))->assertOk()->assertSee($user->email);
        $this->delete(route('admin.users.destroy', $user))->assertSessionHas('success');
        $this->assertSoftDeleted($user);
        $this->get(route('admin.users.index'))->assertOk()->assertDontSee($user->email);
        $this->get(route('admin.users.index', ['deleted' => 1]))->assertOk()->assertSee($user->email);
        $this->patch(route('admin.users.restore', $user))->assertSessionHas('success');
        $this->assertNotSoftDeleted($user);
    }

    public function test_review_moderation_and_rating_deletion_work_in_both_lists(): void
    {
        $this->signIn();
        $country = Country::create(['name' => 'Италия']);
        $film = Film::create($this->filmData($country, 'Первый фильм'));
        $otherFilm = Film::create($this->filmData($country, 'Скрытый фильм'));
        $user = $this->viewer();
        $review = Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => str_repeat('Подробный отзыв. ', 15).'Конец отзыва.']);
        $otherReview = Review::create(['film_id' => $otherFilm->id, 'user_id' => $user->id, 'message' => 'Другой отзыв.']);
        $rating = Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 5]);
        Rating::create(['film_id' => $otherFilm->id, 'user_id' => $user->id, 'ball' => 3]);
        $otherFilm->delete();
        $user->delete();

        $this->get(route('admin.reviews.index'))->assertOk()->assertSee('Другой отзыв.')
            ->assertDontSee(route('admin.films.show', $otherFilm));
        $this->get(route('admin.films.reviews.index', $film))->assertOk()->assertSee('Конец отзыва.')
            ->assertDontSee('Другой отзыв.');
        $this->patch(route('admin.reviews.approved', $review))->assertSessionHas('success');
        $this->assertTrue($review->fresh()->is_approved);
        $this->delete(route('admin.reviews.destroy', $review))->assertSessionHas('success');
        $this->assertSoftDeleted($review);
        $this->assertNotSoftDeleted($otherReview);

        $this->get(route('admin.ratings.index'))->assertOk()->assertSee('Скрытый фильм');
        $this->get(route('admin.films.ratings.index', $film))->assertOk()->assertDontSee('Скрытый фильм');
        $this->delete(route('admin.ratings.destroy', $rating))->assertSessionHas('success');
        $this->assertModelMissing($rating);
    }

    private function signIn(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
    }

    private function viewer(): User
    {
        return User::create([
            'fio' => 'Зритель каталога',
            'email' => 'viewer@example.com',
            'password' => 'test-password',
            'gender_id' => Gender::create(['name' => 'Мужской'])->id,
        ]);
    }

    private function filmData(Country $country, string $name): array
    {
        return [
            'name' => $name,
            'country_id' => $country->id,
            'duration' => 95,
            'year_of_issue' => 1899,
            'age' => 12,
            'link_video' => 'https://example.com/video.mp4',
        ];
    }
}
