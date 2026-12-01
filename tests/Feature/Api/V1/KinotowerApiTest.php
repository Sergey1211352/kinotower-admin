<?php

namespace Tests\Feature\Api\V1;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KinotowerApiTest extends TestCase
{
    use RefreshDatabase;

    private function seedBaseData(): array
    {
        $male = Gender::create(['name' => 'Мужской']);
        $female = Gender::create(['name' => 'Женский']);

        $country1 = Country::create(['name' => 'США']);
        $country2 = Country::create(['name' => 'Казахстан']);

        $parentCat = Category::create(['name' => 'Кино', 'parent_id' => null]);
        $childCat = Category::create(['name' => 'Фантастика', 'parent_id' => $parentCat->id]);

        $user = User::create([
            'fio' => 'Ivanov Ivan',
            'birthday' => '2006-04-15',
            'gender_id' => $male->id,
            'email' => 'ivanov@ivan.kz',
            'password' => Hash::make('asdf1234'),
        ]);

        $film1 = Film::create([
            'name' => 'Black Mirror',
            'country_id' => $country1->id,
            'duration' => 150,
            'year_of_issue' => 2010,
            'age' => 18,
            'link_img' => null,
            'link_kinopoisk' => null,
            'link_video' => 'https://example.com/bm.mp4',
        ]);
        $film1->categories()->attach($childCat->id);

        $film2 = Film::create([
            'name' => 'Alpha Film',
            'country_id' => $country2->id,
            'duration' => 110,
            'year_of_issue' => 2022,
            'age' => 16,
            'link_img' => 'https://example.com/alpha.jpg',
            'link_kinopoisk' => 'https://kinopoisk.ru/film/1',
            'link_video' => 'https://example.com/alpha.mp4',
        ]);
        $film2->categories()->attach($parentCat->id);

        Review::create([
            'film_id' => $film1->id,
            'user_id' => $user->id,
            'message' => 'Very Good!',
            'is_approved' => 1,
        ]);

        Review::create([
            'film_id' => $film1->id,
            'user_id' => $user->id,
            'message' => 'Pending review',
            'is_approved' => 0,
        ]);

        Rating::create([
            'film_id' => $film1->id,
            'user_id' => $user->id,
            'ball' => 5,
        ]);

        return compact('male', 'female', 'country1', 'country2', 'parentCat', 'childCat', 'user', 'film1', 'film2');
    }

    public function test_get_films_list_with_filters_sort_and_pagination(): void
    {
        $data = $this->seedBaseData();

        $res = $this->getJson('/api/v1/films?page=1&size=10&sortBy=name&sortDir=asc');
        $res->assertStatus(200)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('page', 1)
            ->assertJsonPath('total', 2)
            ->assertJsonPath('films.0.name', 'Alpha Film');

        $filtered = $this->getJson('/api/v1/films?country=' . $data['country1']->id . '&category=' . $data['childCat']->id . '&search=Black');
        $filtered->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.name', 'Black Mirror')
            ->assertJsonPath('films.0.country.name', 'США')
            ->assertJsonPath('films.0.reviewCount', 2);
    }

    public function test_get_film_by_id_and_404(): void
    {
        $data = $this->seedBaseData();

        $this->getJson('/api/v1/films/' . $data['film1']->id)
            ->assertStatus(200)
            ->assertJsonPath('name', 'Black Mirror');

        $this->getJson('/api/v1/films/999999')
            ->assertStatus(404)
            ->assertJsonPath('message', 'Film not found');
    }

    public function test_get_categories_countries_and_genders(): void
    {
        $this->seedBaseData();

        $this->getJson('/api/v1/categories')
            ->assertStatus(200)
            ->assertJsonStructure(['categories' => [['id', 'name', 'parentCategory', 'filmCount']]]);

        $this->getJson('/api/v1/countries')
            ->assertStatus(200)
            ->assertJsonStructure(['countries' => [['id', 'name', 'filmCount']]]);

        $this->getJson('/api/v1/genders')
            ->assertStatus(200)
            ->assertJsonPath('genders.0.name', 'Мужской');
    }

    public function test_get_film_approved_reviews_and_404(): void
    {
        $data = $this->seedBaseData();

        $res = $this->getJson('/api/v1/films/' . $data['film1']->id . '/reviews');
        $res->assertStatus(200)
            ->assertJsonCount(1, 'reviews')
            ->assertJsonPath('reviews.0.message', 'Very Good!');

        $this->getJson('/api/v1/films/999999/reviews')
            ->assertStatus(404)
            ->assertJsonPath('message', 'Film not found');
    }

    public function test_signup_signin_and_signout(): void
    {
        $male = Gender::create(['name' => 'Мужской']);

        $signup = $this->postJson('/api/v1/auth/signup', [
            'fio' => 'Petrov Petr',
            'email' => 'petrov@example.kz',
            'password' => 'secret123',
            'birthday' => '2005-05-05',
            'gender_id' => $male->id,
        ]);

        $signup->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('fio', 'Petrov Petr')
            ->assertJsonStructure(['token', 'id']);

        $signin = $this->postJson('/api/v1/auth/signin', [
            'email' => 'petrov@example.kz',
            'password' => 'secret123',
        ]);

        $signin->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $token = $signin->json('token');

        $this->postJson('/api/v1/auth/signin', [
            'email' => 'petrov@example.kz',
            'password' => 'wrongpass',
        ])->assertStatus(401)
            ->assertJsonPath('message', 'Wrong email or password');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/auth/signout')
            ->assertStatus(200)
            ->assertJsonPath('status', 'success');
    }

    public function test_protected_user_endpoints_and_account_deletion(): void
    {
        $data = $this->seedBaseData();
        $token = $data['user']->createToken('test')->plainTextToken;

        $this->getJson('/api/v1/users/' . $data['user']->id)->assertStatus(401);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/users/' . $data['user']->id)
            ->assertStatus(200)
            ->assertJsonPath('fio', 'Ivanov Ivan')
            ->assertJsonPath('reviewCount', 2)
            ->assertJsonPath('ratingCount', 1);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/v1/users', [
                'fio' => 'Ivanov Updated',
                'email' => 'ivanov.updated@ivan.kz',
                'birthday' => '2006-04-15',
                'gender_id' => $data['female']->id,
            ])
            ->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/users')
            ->assertStatus(204);
    }

    public function test_user_reviews_create_list_and_delete(): void
    {
        $data = $this->seedBaseData();
        $token = $data['user']->createToken('test')->plainTextToken;

        $created = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/users/' . $data['user']->id . '/reviews', [
                'film_id' => $data['film2']->id,
                'message' => 'Awesome movie!',
            ]);

        $created->assertStatus(201)
            ->assertJsonPath('message', 'Awesome movie!')
            ->assertJsonPath('is_approved', 0);

        $reviewId = $created->json('id');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/users/' . $data['user']->id . '/reviews')
            ->assertStatus(200)
            ->assertJsonCount(3, 'reviews');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/users/' . $data['user']->id . '/reviews/' . $reviewId)
            ->assertStatus(204);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/users/' . $data['user']->id . '/reviews/999999')
            ->assertStatus(404)
            ->assertJsonPath('message', 'Review not found');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/users/999999/reviews')
            ->assertStatus(404)
            ->assertJsonPath('message', 'User not found');
    }

    public function test_user_ratings_create_duplicate_list_and_delete(): void
    {
        $data = $this->seedBaseData();
        $token = $data['user']->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/users/' . $data['user']->id . '/ratings', [
                'film_id' => $data['film1']->id,
                'ball' => 4,
            ])
            ->assertStatus(401)
            ->assertJsonPath('message', 'Score exist');

        $created = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/users/' . $data['user']->id . '/ratings', [
                'film_id' => $data['film2']->id,
                'ball' => 5,
            ]);

        $created->assertStatus(201)
            ->assertJsonPath('score', 5);

        $ratingId = $created->json('id');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/users/' . $data['user']->id . '/ratings')
            ->assertStatus(200)
            ->assertJsonCount(2, 'ratings');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/users/' . $data['user']->id . '/ratings/' . $ratingId)
            ->assertStatus(204);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/users/' . $data['user']->id . '/ratings/999999')
            ->assertStatus(404)
            ->assertJsonPath('message', 'Rating not found');
    }
}