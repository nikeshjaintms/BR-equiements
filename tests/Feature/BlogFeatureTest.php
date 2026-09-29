<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Blog;
use App\Models\User;

class BlogFeatureTest extends TestCase
{
    public function test_blogs_page_loads_successfully()
    {
        $response = $this->get('/blogs');
        $response->assertStatus(200);
        $response->assertSee('Industrial Lift Insights');
    }

    public function test_blog_details_page_loads_successfully()
    {
        $blog = Blog::first();
        $this->assertNotNull($blog);

        $response = $this->get('/blog/' . $blog->slug);
        $response->assertStatus(200);
        $response->assertSee($blog->title);
    }

    public function test_blog_category_filter()
    {
        $blog = Blog::first();
        $response = $this->get('/blogs?category=' . urlencode($blog->category));
        $response->assertStatus(200);
        $response->assertSee($blog->title);
    }

    public function test_admin_blogs_index()
    {
        $response = $this->get('/admin/blogs');
        $response->assertStatus(200);
        $response->assertSee('Blog & Technical Articles', false);
    }

    public function test_admin_blogs_create_form()
    {
        $response = $this->get('/admin/blogs/create');
        $response->assertStatus(200);
        $response->assertSee('Publish New Article');
    }

    public function test_admin_blogs_edit_form()
    {
        $blog = Blog::first();
        $response = $this->get('/admin/blogs/' . $blog->id . '/edit');
        $response->assertStatus(200);
        $response->assertSee('Edit Article');
    }

    public function test_admin_blog_store_update_delete_lifecycle()
    {
        // 1. Store
        $postData = [
            'title' => 'Test Automated Lift Engineering Article',
            'category' => 'Custom Fabrication',
            'author' => 'Test Engineer',
            'short_description' => 'A short summary for automated test article.',
            'description' => '<p>Detailed article test body.</p>',
            'meta_title' => 'Test SEO Title',
            'meta_description' => 'Test SEO Description',
            'meta_keywords' => 'test, hydraulic',
            'is_published' => 1,
        ];

        $response = $this->post('/admin/blogs', $postData);
        $response->assertRedirect('/admin/blogs');
        
        $createdBlog = Blog::where('slug', 'test-automated-lift-engineering-article')->first();
        $this->assertNotNull($createdBlog);
        $this->assertEquals('Test Automated Lift Engineering Article', $createdBlog->title);

        // 2. Update
        $updateData = [
            'title' => 'Updated Automated Lift Engineering Article',
            'category' => 'Custom Fabrication',
            'author' => 'Updated Engineer',
            'short_description' => 'An updated summary.',
            'description' => '<p>Updated article test body content.</p>',
            'meta_title' => 'Updated SEO Title',
            'meta_description' => 'Updated SEO Description',
            'meta_keywords' => 'updated, test',
            'is_published' => 1,
        ];

        $response = $this->put('/admin/blogs/' . $createdBlog->id, $updateData);
        $response->assertRedirect('/admin/blogs');

        $updatedBlog = Blog::find($createdBlog->id);
        $this->assertEquals('Updated Automated Lift Engineering Article', $updatedBlog->title);
        $this->assertEquals('updated-automated-lift-engineering-article', $updatedBlog->slug);

        // 3. Delete
        $response = $this->delete('/admin/blogs/' . $updatedBlog->id);
        $response->assertRedirect('/admin/blogs');
        $this->assertNull(Blog::find($createdBlog->id));
    }
}
