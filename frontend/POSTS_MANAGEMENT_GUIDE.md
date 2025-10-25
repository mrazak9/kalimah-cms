# Posts Management Guide - Kalimah CMS Frontend

## Tahap 3A: Posts Management (CRUD) ✅

Tahap ketiga telah selesai! Berikut adalah implementasi lengkap Posts Management dengan CRUD, pagination, search, filters, dan integrasi tags & categories.

## 🎯 Yang Telah Dikerjakan

### 1. API Services

#### Posts API (`src/api/posts.js`)
Service untuk manage posts:
- `getAll(params)` - Get all posts with filters
- `getById(id)` - Get single post
- `create(data)` - Create new post
- `update(id, data)` - Update post
- `delete(id)` - Delete post

#### Categories API (`src/api/categories.js`)
Service untuk manage categories:
- `getAll(params)` - Get all categories
- `getById(id)` - Get single category
- `create(data)` - Create category
- `update(id, data)` - Update category
- `delete(id)` - Delete category

#### Tags API (`src/api/tags.js`)
Service untuk manage tags:
- `getAll(params)` - Get all tags
- `getById(id)` - Get single tag
- `create(data)` - Create tag
- `update(id, data)` - Update tag
- `delete(id)` - Delete tag

#### Media API (`src/api/media.js`)
Service untuk media upload:
- `getAll(params)` - Get all media
- `getById(id)` - Get single media
- `upload(file, onUploadProgress)` - Upload file with progress
- `delete(id)` - Delete media

---

### 2. Pinia Stores

#### Posts Store (`src/stores/posts.js`)
State management untuk posts:

**State:**
- `posts` - Array of posts
- `currentPost` - Single post being edited
- `pagination` - Pagination data
- `isLoading` - Loading state
- `error` - Error message

**Actions:**
- `fetchPosts(params)` - Fetch posts with filters
- `fetchPost(id)` - Fetch single post
- `createPost(data)` - Create new post
- `updatePost(id, data)` - Update post
- `deletePost(id)` - Delete post
- `clearCurrentPost()` - Clear current post

#### Categories Store (`src/stores/categories.js`)
State management untuk categories dengan actions: fetchCategories, createCategory, deleteCategory

#### Tags Store (`src/stores/tags.js`)
State management untuk tags dengan actions: fetchTags, createTag, deleteTag

---

### 3. Reusable Components

#### Pagination Component (`src/components/common/Pagination.vue`)
Komponen pagination yang powerful dengan:
- First, previous, next, last buttons
- Page numbers dengan smart display
- Mobile responsive
- "Showing X to Y of Z results" info

**Usage:**
```vue
<Pagination
  :current-page="pagination.current_page"
  :total-pages="pagination.last_page"
  :per-page="pagination.per_page"
  :total="pagination.total"
  @page-changed="handlePageChange"
/>
```

---

#### SearchInput Component (`src/components/common/SearchInput.vue`)
Search input dengan debounce:
- Auto debounce (default 300ms)
- Clear button
- Search icon
- Customizable placeholder

**Usage:**
```vue
<SearchInput
  v-model="searchQuery"
  placeholder="Search posts..."
  @search="handleSearch"
/>
```

---

#### FormSelect Component (`src/components/forms/FormSelect.vue`)
Dropdown select dengan:
- Label & placeholder support
- Error state
- Help text
- Customizable value/label keys

**Usage:**
```vue
<FormSelect
  v-model="categoryId"
  label="Category"
  :options="categories"
  value-key="id"
  label-key="name"
  placeholder="Select category"
  :error="errors.category"
/>
```

---

#### FormTextarea Component (`src/components/forms/FormTextarea.vue`)
Textarea dengan:
- Resizable
- Customizable rows
- Error & help text support

**Usage:**
```vue
<FormTextarea
  v-model="content"
  label="Content"
  :rows="10"
  placeholder="Write your content..."
  :error="errors.content"
/>
```

---

### 4. Posts List View (`src/views/posts/PostsView.vue`)

**Features:**
✅ Posts table dengan all data
✅ Search posts by title/content
✅ Filter by status (draft, published, scheduled)
✅ Filter by category
✅ Pagination
✅ Delete confirmation modal
✅ Loading states
✅ Empty states
✅ Status badges dengan color coding
✅ Responsive table
✅ Clear filters button

**Layout:**
```
[Header] [New Post Button]
[Search] [Status Filter] [Category Filter] [Clear Filters]
[Posts Table]
  - Title & Slug
  - Category
  - Author
  - Status (colored badge)
  - Date
  - Actions (Edit | Delete)
[Pagination]
```

**Filters:**
- Search: Debounced search by title/content
- Status: Filter by draft/published/scheduled
- Category: Filter by category
- Clear Filters: Reset all filters

---

### 5. Post Form View (`src/views/posts/PostFormView.vue`)

**Features:**
✅ Create & Edit mode
✅ Auto-generate slug from title
✅ Rich form with all fields
✅ Tags management (add/remove)
✅ Category selection
✅ Status selection
✅ Publish date picker
✅ Featured post checkbox
✅ Featured image with preview
✅ SEO fields (meta title, description, keywords)
✅ Form validation
✅ Loading states
✅ Success/error messages
✅ Delete button (edit mode)
✅ Back button

**Form Sections:**

#### Main Content (Left Column)
1. **Post Content Card**
   - Title (required)
   - Slug (auto-generated)
   - Excerpt (optional)
   - Content (required, textarea)

2. **SEO Settings Card**
   - Meta Title
   - Meta Description
   - Meta Keywords

#### Sidebar (Right Column)
1. **Publish Card**
   - Status dropdown (draft/published/scheduled)
   - Publish date picker
   - Featured checkbox

2. **Organization Card**
   - Category dropdown
   - Tags multi-select with chips

3. **Featured Image Card**
   - Image URL input
   - Image preview

4. **Actions Card**
   - Save button
   - Delete button (edit mode)

**Auto Features:**
- Slug auto-generated from title
- Form validation before submit
- Auto redirect after save
- Load existing data in edit mode
- Handle backend validation errors

---

## 📁 File Structure

```
frontend/src/
├── api/
│   ├── posts.js              ✅ Posts API
│   ├── categories.js         ✅ Categories API
│   ├── tags.js               ✅ Tags API
│   └── media.js              ✅ Media API
├── stores/
│   ├── posts.js              ✅ Posts store
│   ├── categories.js         ✅ Categories store
│   └── tags.js               ✅ Tags store
├── components/
│   ├── common/
│   │   ├── Pagination.vue    ✅ Pagination component
│   │   └── SearchInput.vue   ✅ Search component
│   └── forms/
│       ├── FormSelect.vue    ✅ Select dropdown
│       └── FormTextarea.vue  ✅ Textarea component
└── views/
    └── posts/
        ├── PostsView.vue     ✅ Posts list
        └── PostFormView.vue  ✅ Create/Edit form
```

---

## 🎨 UI Components Breakdown

### Posts Table
```
┌────────────────────────────────────────────────────────────┐
│ Posts                                    [+ New Post]       │
├────────────────────────────────────────────────────────────┤
│ [Search...] [Status ▾] [Category ▾] [Clear Filters]       │
├────────────────────────────────────────────────────────────┤
│ Title      │ Category │ Author │ Status │ Date  │ Actions │
├────────────────────────────────────────────────────────────┤
│ Post 1     │ Tech     │ Admin  │ 🟢 Pub │ Jan 1 │ Edit Del│
│ Post 2     │ News     │ Editor │ ⚪ Drf │ Jan 2 │ Edit Del│
└────────────────────────────────────────────────────────────┘
│                « 1 2 3 ... 10 »                            │
└────────────────────────────────────────────────────────────┘
```

### Post Form
```
┌──────────────────┬──────────────┐
│ Post Content     │ ┌──────────┐ │
│ ├─ Title*        │ │ Publish  │ │
│ ├─ Slug          │ │ Status▾  │ │
│ ├─ Excerpt       │ │ Date     │ │
│ └─ Content*      │ │ □Feature │ │
│                  │ └──────────┘ │
│ SEO Settings     │ ┌──────────┐ │
│ ├─ Meta Title    │ │Category▾ │ │
│ ├─ Meta Desc     │ │Tags +    │ │
│ └─ Keywords      │ └──────────┘ │
│                  │ ┌──────────┐ │
│                  │ │Image URL │ │
│                  │ │[Preview] │ │
│                  │ └──────────┘ │
│                  │ [💾 Save]    │
└──────────────────┴──────────────┘
```

---

## 🔄 Data Flow

### Fetching Posts
```
Component         Store                API                Backend
   │              │                    │                   │
   ├─ mount ─────>│                    │                   │
   │              ├─ fetchPosts() ───>│                   │
   │              │                    ├─ GET /posts ────>│
   │              │                    │<── {posts} ──────┤
   │              │<── update state ───┤                   │
   │<── render ───┤                    │                   │
```

### Creating Post
```
Form             Store                API                Backend
 │               │                    │                   │
 ├─ submit ─────>│                    │                   │
 │               ├─ createPost() ───>│                   │
 │               │                    ├─ POST /posts ───>│
 │               │                    │<── {post} ───────┤
 │               │<── add to state ───┤                   │
 │<── redirect ──┤                    │                   │
```

---

## 🧪 Testing Guide

### 1. Test Posts List

**Start servers:**
```bash
# Terminal 1 - Backend
cd backend
php artisan serve

# Terminal 2 - Frontend
cd frontend
npm run dev
```

**Test steps:**
1. Login sebagai admin
2. Navigate to `/posts`
3. Should see posts list (atau empty state jika belum ada)
4. Try search
5. Try status filter
6. Try category filter
7. Test pagination
8. Test delete (should show confirmation)

### 2. Test Create Post

**Test steps:**
1. Click "New Post" button
2. Fill in title (slug auto-generated)
3. Add content
4. Select category
5. Add tags
6. Set status
7. Upload featured image
8. Click "Create Post"
9. Should redirect to posts list
10. New post should appear

### 3. Test Edit Post

**Test steps:**
1. From posts list, click "Edit" on a post
2. Form should be pre-filled
3. Modify fields
4. Click "Update Post"
5. Should save and redirect
6. Changes should be visible in list

### 4. Test Delete Post

**Test steps:**
1. Click "Delete" on a post
2. Confirmation modal should appear
3. Click "Delete" in modal
4. Post should be removed from list
5. Success message should show

### 5. Test Validation

**Test steps:**
1. Try to submit empty form
2. Should show "Title is required"
3. Should show "Content is required"
4. Fill required fields
5. Should submit successfully

---

## 🎨 Status Color Coding

```javascript
published  → 🟢 Green badge
draft      → ⚪ Gray badge
scheduled  → 🔵 Blue badge
```

---

## 🔍 Search & Filter Logic

### Search
Searches in:
- Post title
- Post content
- Post excerpt

Debounced: 300ms

### Status Filter
Options:
- All Status (default)
- Published
- Draft
- Scheduled

### Category Filter
Options:
- All Categories (default)
- Individual categories from database

### Combined Filters
All filters work together:
```
search: "laravel" + status: "published" + category: "Tech"
= Shows published posts in Tech category containing "laravel"
```

---

## 🚀 Features Implemented

### List View
- [x] Posts table dengan semua data
- [x] Search dengan debounce
- [x] Filter by status
- [x] Filter by category
- [x] Clear filters
- [x] Pagination
- [x] Delete confirmation
- [x] Loading states
- [x] Empty states
- [x] Status badges
- [x] Date formatting
- [x] Responsive design

### Form View
- [x] Create mode
- [x] Edit mode
- [x] All post fields
- [x] Auto-generate slug
- [x] Tags management
- [x] Category selection
- [x] Status selection
- [x] Publish date
- [x] Featured checkbox
- [x] Featured image preview
- [x] SEO fields
- [x] Form validation
- [x] Error handling
- [x] Success messages
- [x] Delete button (edit mode)
- [x] Back navigation

---

## 📝 API Endpoints Used

```
GET    /api/posts              - List posts dengan filters
GET    /api/posts/:id          - Get single post
POST   /api/posts              - Create post
PUT    /api/posts/:id          - Update post
DELETE /api/posts/:id          - Delete post

GET    /api/categories         - List categories
GET    /api/tags               - List tags
```

---

## 🎯 Next Steps

### Tahap 3B - Media Library (Recommended)
- File upload dengan drag & drop
- Image preview grid
- File type filters
- Delete functionality
- Upload progress
- Image picker untuk posts

### Tahap 3C - Rich Text Editor
- Install TinyMCE atau Quill
- Replace textarea dengan editor
- Image upload dalam editor
- Formatting tools
- Code blocks
- Embed media

### Tahap 4 - Categories & Tags Management
- Categories CRUD
- Hierarchical categories
- Tags CRUD
- Bulk actions

---

## 💡 Tips & Tricks

### Auto Slug Generation
Title akan otomatis di-convert jadi slug:
```
"Hello World!" → "hello-world"
"My First Post" → "my-first-post"
```

### Date Formatting
Format: "Jan 15, 2025"
```javascript
formatDate(dateString) {
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}
```

### Tags Management
- Click tag name untuk remove
- Select dari dropdown untuk add
- Tampil sebagai colored chips

---

## 🐛 Troubleshooting

### Posts not loading
**Check:**
- Backend running?
- Seeded database?
- CORS configured?
- Network tab for errors

### Image not showing
**Check:**
- Valid URL?
- CORS for external images?
- Image actually exists?

### Validation errors
**Check:**
- Required fields filled?
- Slug unique?
- Backend error response

### Filters not working
**Check:**
- API supports filter params?
- Backend handles search/filter?
- Console for errors

---

## ✅ Checklist Tahap 3A

- [x] API services (Posts, Categories, Tags, Media)
- [x] Pinia stores (Posts, Categories, Tags)
- [x] Pagination component
- [x] Search component
- [x] Select component
- [x] Textarea component
- [x] Posts list view
- [x] Posts form view
- [x] Create post
- [x] Edit post
- [x] Delete post
- [x] Search posts
- [x] Filter by status
- [x] Filter by category
- [x] Pagination
- [x] Tags management
- [x] SEO fields
- [x] Featured image
- [x] Form validation
- [x] Error handling
- [x] Loading states
- [x] Success messages
- [x] Responsive design

---

**Status: Tahap 3A Selesai ✅**

Posts Management sudah lengkap dan siap digunakan! 🎉

Mau lanjut ke tahap berikutnya?
