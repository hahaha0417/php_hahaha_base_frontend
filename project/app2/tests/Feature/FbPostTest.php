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
        config(['fb-post.tags_file' => $this->directory.'/tags.json']);
        $file = fopen($this->directory.'/posts-2024-03.csv', 'w');
        fputcsv($file, ['貼文 ID', '發布時間', '文字', '貼文網址', '媒體資料 JSON'], ',', '"', '');
        fputcsv($file, ['1', '2024-03-02T10:00:00+0000', "第一行\n第二行", 'https://example.com/post', json_encode([['media' => ['image' => ['src' => 'https://example.com/image.jpg']]]])], ',', '"', '');
        fclose($file);
        file_put_contents($this->directory.'/posts-2024-04.csv', "\"貼文 ID\",發布時間,文字,貼文網址,\"媒體資料 JSON\"\n");
    }

    protected function tearDown(): void
    {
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
        $this->assertSame(['生活' => ['1'], '回憶' => ['1']], json_decode(file_get_contents($this->directory.'/tags.json'), true));
        $this->get('/fb_post?month=2024-03')->assertOk()->assertSee('生活')->assertSee('回憶');
        $this->get('/fb_post_calender?month=2024-03')->assertOk()->assertSee('生活')->assertSee('回憶')->assertSee('data-post-id="1"', false);
        $this->postJson('/fb_post/tags', ['post_id' => '1', 'tags' => []])->assertOk();
        $this->assertSame([], json_decode(file_get_contents($this->directory.'/tags.json'), true));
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
        $tags = json_decode(file_get_contents($this->directory.'/tags.json'), true);
        $this->assertCount(4, $tags['本頁']);
        $this->assertCount(34, $tags['全部']);
        $this->assertNotContains('1', $tags['全部']);
        $this->postJson('/fb_post_search/tags?search_type=post&q=批次測試&page=2', ['scope' => 'page', 'operation' => 'remove', 'tags' => ['全部']])->assertOk()->assertJson(['count' => 4]);
        $tags = json_decode(file_get_contents($this->directory.'/tags.json'), true);
        $this->assertCount(30, $tags['全部']);
        $this->assertCount(4, $tags['本頁']);
        $this->postJson('/fb_post_search/tags?search_type=post&q=批次測試', ['scope' => 'all', 'operation' => 'remove', 'tags' => ['全部']])->assertOk()->assertJson(['count' => 30]);
        $this->assertArrayNotHasKey('全部', json_decode(file_get_contents($this->directory.'/tags.json'), true));
    }

    public function test_month_bulk_tags_only_affect_matching_posts_in_selected_month(): void
    {
        $file = fopen($this->directory.'/posts-2023-02.csv', 'w');
        fputcsv($file, ['貼文 ID', '發布時間', '文字', '貼文網址', '媒體資料 JSON'], ',', '"', '');
        fputcsv($file, ['2', '2023-02-10T10:00:00+0000', '第二行', '', '[]'], ',', '"', '');
        fclose($file);
        $this->postJson('/fb_post_search/tags?month=2024-03&q=第二行', ['scope' => 'all', 'source' => 'month', 'tags' => ['測試']])->assertOk()->assertJson(['count' => 1]);
        $tags = json_decode(file_get_contents($this->directory.'/tags.json'), true);
        $this->assertSame(['1'], $tags['測試']);
        $this->postJson('/fb_post_search/tags?month=2024-03&q=第二行', ['scope' => 'all', 'source' => 'month', 'operation' => 'remove', 'tags' => ['測試']])->assertOk()->assertJson(['count' => 1]);
    }
}
