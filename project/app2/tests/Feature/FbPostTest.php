<?php

namespace Tests\Feature;

use Tests\TestCase;

class FbPostTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->directory = sys_get_temp_dir().'/fb-post-test-'.uniqid();
        mkdir($this->directory);
        config(['fb-post.directory' => $this->directory]);
        config(['fb-post.tags_file' => $this->directory.'/tags.json', 'fb-post.tags_directory' => $this->directory.'/monthly-tags']);
        $file = fopen($this->directory.'/posts-2024-03.csv', 'w');
        fputcsv($file, ['貼文 ID', '發布時間', '文字', '貼文網址', '媒體資料 JSON'], ',', '"', '');
        fputcsv($file, ['1', '2024-03-02T10:00:00+0000', "第一行\n第二行", 'https://example.com/post', json_encode([['media' => ['image' => ['src' => 'https://example.com/image.jpg']]]])], ',', '"', '');
        fclose($file);
        file_put_contents($this->directory.'/posts-2024-04.csv', "\"貼文 ID\",發布時間,文字,貼文網址,\"媒體資料 JSON\"\n");
    }

    protected function tearDown(): void
    {
        if (is_dir($this->directory.'/monthly-tags')) {
            foreach (glob($this->directory.'/monthly-tags/{,.}*', GLOB_BRACE) ?: [] as $file) if (is_file($file)) unlink($file);
            rmdir($this->directory.'/monthly-tags');
        }
        foreach (glob($this->directory.'/*') ?: [] as $file) unlink($file);
        rmdir($this->directory);
        parent::tearDown();
    }

    public function test_browses_monthly_csv_and_media(): void
    {
        $this->get('/fb_post')->assertOk()->assertSee('2024 年 03 月')->assertSee('第一行')->assertSee('第二行')->assertSee('https://example.com/image.jpg')->assertSee('https://example.com/post');
        $this->get('/fb_post?month=2024-04')->assertOk()->assertSee('這個月沒有貼文')->assertDontSee('第一行');
    }

    public function test_search_filters_selected_month(): void
    {
        $this->get('/fb_post?month=2024-03&q=不存在')->assertOk()->assertSee('找不到符合的貼文')->assertDontSee('第一行');
        $this->get('/fb_post?month=2024-03&q=第二行')->assertOk()->assertSee('第一行');
    }

    public function test_tags_are_saved_loaded_and_removed(): void
    {
        $this->postJson('/fb_post/tags', ['post_id' => '1', 'tags' => ['生活', '回憶', '生活']])->assertOk()->assertJson(['tags' => ['生活', '回憶']]);
        $this->assertSame(['生活' => ['2024-03' => ['1']], '回憶' => ['2024-03' => ['1']]], json_decode(file_get_contents($this->directory.'/monthly-tags/2024-03.json'), true));
        $this->get('/fb_post?month=2024-03')->assertOk()->assertSee('生活')->assertSee('回憶');
        $this->get('/fb_post_calender?month=2024-03')->assertOk()->assertSee('生活')->assertSee('回憶')->assertSee('data-post-id="1"', false);
        $this->postJson('/fb_post/tags', ['post_id' => '1', 'tags' => []])->assertOk();
        $this->assertSame([], json_decode(file_get_contents($this->directory.'/monthly-tags/2024-03.json'), true));
    }

    public function test_searches_and_highlights_post_text_or_tags(): void
    {
        $this->postJson('/fb_post/tags', ['post_id' => '1', 'tags' => ['生活回憶']])->assertOk();
        $this->get('/fb_post?month=2024-03&search_type=tag&q=回憶')->assertOk()->assertSee('<mark class="highlight">回憶</mark>', false)->assertSee('第一行');
        $this->get('/fb_post?month=2024-03&search_type=post&q=第二行')->assertOk()->assertSee('<mark class="highlight">第二行</mark>', false);
        $this->get('/fb_post?month=2024-03&search_type=tag&q=第二行')->assertOk()->assertDontSee('第一行');
        $this->get('/fb_post_calender?month=2024-03&search_type=tag&q=回憶')->assertOk()->assertSee('<mark class="highlight">回憶</mark>', false)->assertSee('2024-03-31');
        $this->get('/fb_post_calender?month=2024-03&search_type=post&q=第二行')->assertOk()->assertSee('<mark class="highlight">第二行</mark>', false);
        $this->get('/fb_post_calender?month=2024-03&search_type=tag&q=第二行')->assertOk()->assertDontSee('第一行')->assertSee('2024-03-31');
        $this->get('/fb_post_calender?month=2024-03&search_type=tag&q=不存在&show_all=1')->assertOk()->assertSee('第一行')->assertSee('符合 0 篇');
        $this->get('/fb_post_calender?month=2024-03&search_type=tag&q=回憶&show_all=1')->assertOk()->assertSee('calendar-post match', false);
    }

    public function test_searches_all_months_with_date_and_tag_filters(): void
    {
        $file = fopen($this->directory.'/posts-2023-02.csv', 'w');
        fputcsv($file, ['貼文 ID', '發布時間', '文字', '貼文網址', '媒體資料 JSON'], ',', '"', '');
        fputcsv($file, ['2', '2023-02-10T10:00:00+0000', '另一篇貼文', '', '[]'], ',', '"', '');
        fclose($file);
        $this->postJson('/fb_post/tags', ['post_id' => '1', 'tags' => ['回憶']])->assertOk();
        $this->get('/fb_post_search')->assertOk()->assertSee('第一行')->assertSee('另一篇貼文');
        $this->get('/fb_post_search?date_to=2023-12-31')->assertOk()->assertSee('另一篇貼文')->assertDontSee('第一行');
        $this->get('/fb_post_search?search_type=tag&q=回憶&date_from=2024-01-01')->assertOk()->assertSee('第一行')->assertDontSee('另一篇貼文')->assertSee('<mark class="highlight">回憶</mark>', false);
    }

    public function test_bulk_tags_can_target_page_or_all_filtered_results(): void
    {
        $file = fopen($this->directory.'/posts-2024-03.csv', 'a');
        for ($i = 2; $i <= 35; $i++) {
            fputcsv($file, [(string) $i, '2024-03-03T10:00:00+0000', '批次測試', '', '[]'], ',', '"', '');
        }
        fclose($file);
        $this->postJson('/fb_post_search/tags?search_type=post&q=批次測試&page=2', ['scope' => 'page', 'tags' => ['本頁']])->assertOk()->assertJson(['count' => 4]);
        $this->postJson('/fb_post_search/tags?search_type=post&q=批次測試&page=2', ['scope' => 'all', 'tags' => ['全部']])->assertOk()->assertJson(['count' => 34]);
        $tags = json_decode(file_get_contents($this->directory.'/monthly-tags/2024-03.json'), true);
        $this->assertCount(4, $tags['本頁']['2024-03']);
        $this->assertCount(34, $tags['全部']['2024-03']);
        $this->assertNotContains('1', $tags['全部']['2024-03']);
        $this->postJson('/fb_post_search/tags?search_type=post&q=批次測試&page=2', ['scope' => 'page', 'operation' => 'remove', 'tags' => ['全部']])->assertOk()->assertJson(['count' => 4]);
        $tags = json_decode(file_get_contents($this->directory.'/monthly-tags/2024-03.json'), true);
        $this->assertCount(30, $tags['全部']['2024-03']);
        $this->assertCount(4, $tags['本頁']['2024-03']);
        $this->postJson('/fb_post_search/tags?search_type=post&q=批次測試', ['scope' => 'all', 'operation' => 'remove', 'tags' => ['全部']])->assertOk()->assertJson(['count' => 30]);
        $this->assertArrayNotHasKey('全部', json_decode(file_get_contents($this->directory.'/monthly-tags/2024-03.json'), true));
    }

    public function test_month_bulk_tags_only_affect_matching_posts_in_selected_month(): void
    {
        $file = fopen($this->directory.'/posts-2023-02.csv', 'w');
        fputcsv($file, ['貼文 ID', '發布時間', '文字', '貼文網址', '媒體資料 JSON'], ',', '"', '');
        fputcsv($file, ['2', '2023-02-10T10:00:00+0000', '第二行', '', '[]'], ',', '"', '');
        fclose($file);
        $this->postJson('/fb_post_search/tags?month=2024-03&q=第二行', ['scope' => 'all', 'source' => 'month', 'tags' => ['測試']])->assertOk()->assertJson(['count' => 1]);
        $tags = json_decode(file_get_contents($this->directory.'/monthly-tags/2024-03.json'), true);
        $this->assertSame(['1'], $tags['測試']['2024-03']);
        $this->postJson('/fb_post_search/tags?month=2024-03&q=第二行', ['scope' => 'all', 'source' => 'month', 'operation' => 'remove', 'tags' => ['測試']])->assertOk()->assertJson(['count' => 1]);
    }

    public function test_calendar_bulk_tags_follow_displayed_search_results(): void
    {
        foreach (['/fb_post_calender'] as $route) {
            $this->get($route.'?month=2024-03&q=不存在&show_all=1')
                ->assertOk()->assertSee('為顯示的 1 篇新增標籤');
        }

        $payload = ['scope' => 'all', 'source' => 'month', 'tags' => ['日曆']];
        $this->postJson('/fb_post_search/tags?month=2024-03&q=不存在', $payload)->assertOk()->assertJson(['count' => 0]);
        $this->postJson('/fb_post_search/tags?month=2024-03&q=不存在&show_all=1', $payload)->assertOk()->assertJson(['count' => 1]);
        $this->assertSame(['1'], json_decode(file_get_contents($this->directory.'/monthly-tags/2024-03.json'), true)['日曆']['2024-03']);
        $this->postJson('/fb_post_search/tags?month=2024-03&q=不存在&show_all=1', $payload + ['operation' => 'remove'])->assertOk()->assertJson(['count' => 1]);
    }

    public function test_day_bulk_tags_only_update_selected_posts_on_that_day(): void
    {
        $file = fopen($this->directory.'/posts-2024-03.csv', 'a');
        fputcsv($file, ['2', '2024-03-02T12:00:00', '同日', '', '[]'], ',', '"', '');
        fputcsv($file, ['3', '2024-03-03T12:00:00', '其他日期', '', '[]'], ',', '"', '');
        fclose($file);
        $payload = ['scope' => 'ids', 'source' => 'day', 'day' => '2024-03-02', 'ids' => ['1', '3'], 'tags' => ['局部']];
        $this->postJson('/fb_post_search/tags', $payload)->assertOk()->assertJson(['count' => 1]);
        $tags = json_decode(file_get_contents($this->directory.'/monthly-tags/2024-03.json'), true);
        $this->assertSame(['1'], $tags['局部']['2024-03']);
        $this->postJson('/fb_post_search/tags', $payload + ['operation' => 'remove'])->assertOk()->assertJson(['count' => 1]);
    }

    public function test_calendar_supports_multiple_tags_with_or_and_and(): void
    {
        $file = fopen($this->directory.'/posts-2024-03.csv', 'a');
        fputcsv($file, ['2', '2024-03-02T12:00:00', '另一篇', '', '[]'], ',', '"', '');
        fclose($file);
        $this->postJson('/fb_post/tags', ['post_id' => '1', 'tags' => ['alpha', 'beta']])->assertOk();
        $this->postJson('/fb_post/tags', ['post_id' => '2', 'tags' => ['alpha']])->assertOk();
        $this->get('/fb_post_calender?month=2024-03&search_type=tag&q=alpha%2Cbeta')
            ->assertOk()->assertViewHas('posts', fn ($posts) => count($posts) === 2);
        $this->get('/fb_post_calender?month=2024-03&search_type=tag&q=alpha%2Cbeta&tag_logic=and')
            ->assertOk()->assertSee('<mark class="highlight">alpha</mark>', false)->assertSee('<mark class="highlight">beta</mark>', false)
            ->assertViewHas('posts', fn ($posts) => count($posts) === 1 && $posts[0]['id'] === '1');
        $response = $this->get('/fb_post_calender?month=2024-03&search_type=tag&q=alpha%2Cbeta&tag_logic=and&show_all=1')->assertOk();
        preg_match_all('/<article class="calendar-post(.*?)<\/article>/s', $response->getContent(), $articles);
        $unmatched = array_values(array_filter($articles[0], fn ($article) => ! str_contains($article, 'calendar-post match')));
        $this->assertCount(1, $unmatched);
        $this->assertStringNotContainsString('<mark class="highlight">', $unmatched[0]);
        $this->postJson('/fb_post_search/tags?month=2024-03&search_type=tag&q=alpha%2Cbeta&tag_logic=and&tag_multi=1', ['scope' => 'all', 'source' => 'month', 'tags' => ['selected']])->assertOk()->assertJson(['count' => 1]);
    }

    public function test_month_list_supports_multiple_tags_with_or_and_and(): void
    {
        $file = fopen($this->directory.'/posts-2024-03.csv', 'a');
        fputcsv($file, ['2', '2024-03-02T12:00:00', '另一篇', '', '[]'], ',', '"', '');
        fclose($file);
        $this->postJson('/fb_post/tags', ['post_id' => '1', 'tags' => ['alpha', 'beta']])->assertOk();
        $this->postJson('/fb_post/tags', ['post_id' => '2', 'tags' => ['alpha']])->assertOk();
        $this->get('/fb_post?month=2024-03&search_type=tag&q=alpha%2Cbeta')
            ->assertOk()->assertViewHas('posts', fn ($posts) => $posts->total() === 2);
        $this->get('/fb_post?month=2024-03&search_type=tag&q=alpha%2Cbeta&tag_logic=and')
            ->assertOk()->assertSee('<mark class="highlight">alpha</mark>', false)->assertSee('<mark class="highlight">beta</mark>', false)
            ->assertViewHas('posts', fn ($posts) => $posts->total() === 1 && $posts->items()[0]['id'] === '1');
        $this->postJson('/fb_post_search/tags?month=2024-03&search_type=tag&q=alpha%2Cbeta&tag_logic=and&tag_multi=1', ['scope' => 'all', 'source' => 'month', 'tags' => ['selected']])->assertOk()->assertJson(['count' => 1]);
    }

    public function test_global_search_supports_multiple_tags_dates_and_bulk_scope(): void
    {
        $file = fopen($this->directory.'/posts-2023-02.csv', 'w');
        fputcsv($file, ['貼文 ID', '發布時間', '文字', '貼文網址', '媒體資料 JSON'], ',', '"', '');
        fputcsv($file, ['2', '2023-02-10T10:00:00', '舊貼文', '', '[]'], ',', '"', '');
        fclose($file);
        $this->postJson('/fb_post/tags', ['post_id' => '1', 'tags' => ['alpha', 'beta']])->assertOk();
        $this->postJson('/fb_post/tags', ['post_id' => '2', 'tags' => ['alpha']])->assertOk();
        $this->get('/fb_post_search?search_type=tag&q=alpha%2Cbeta')
            ->assertOk()->assertViewHas('posts', fn ($posts) => $posts->total() === 2);
        $this->get('/fb_post_search?search_type=tag&q=alpha%2Cbeta&tag_logic=and')
            ->assertOk()->assertSee('<mark class="highlight">alpha</mark>', false)->assertSee('<mark class="highlight">beta</mark>', false)
            ->assertViewHas('posts', fn ($posts) => $posts->total() === 1 && $posts->items()[0]['id'] === '1');
        $this->get('/fb_post_search?search_type=tag&q=alpha%2Cbeta&date_to=2023-12-31')
            ->assertOk()->assertViewHas('posts', fn ($posts) => $posts->total() === 1 && $posts->items()[0]['id'] === '2');
        $this->postJson('/fb_post_search/tags?search_type=tag&q=alpha%2Cbeta&tag_logic=and&tag_multi=1', ['scope' => 'all', 'tags' => ['selected']])->assertOk()->assertJson(['count' => 1]);
    }
}
