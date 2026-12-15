-- Dunia Website Supabase Schema, RLS, RPC & Seed Template
-- Jalankan di SQL Editor atau Management API project Supabase Anda

create extension if not exists pgcrypto;

create table if not exists public.dw_profiles (
  id uuid primary key references auth.users(id) on delete cascade,
  email text not null,
  full_name text not null default 'Admin Dunia Website',
  role text not null default 'viewer' check (role in ('admin', 'staff', 'viewer')),
  created_at timestamptz not null default now()
);

create or replace function public.dw_role()
returns text
language sql
stable
security definer
set search_path = public
as $FN1$
  select role from public.dw_profiles where id = auth.uid()
$FN1$;

create table if not exists public.dw_packages (
  id uuid primary key default gen_random_uuid(),
  slug text unique not null,
  name text not null,
  price integer not null,
  tag text not null default '',
  subtitle text not null default '',
  popular boolean not null default false,
  features jsonb not null default '[]'::jsonb,
  sort_order integer not null default 0,
  active boolean not null default true,
  updated_at timestamptz not null default now()
);

create table if not exists public.dw_portfolio (
  id uuid primary key default gen_random_uuid(),
  title text not null,
  cat text not null check (cat in ('landing', 'company', 'medium', 'premium', 'pro')),
  url text not null,
  img text not null,
  sort_order integer not null default 0,
  active boolean not null default true,
  created_at timestamptz not null default now()
);

create unique index if not exists dw_portfolio_title_url_idx on public.dw_portfolio (title, url);

create table if not exists public.dw_testimonials (
  id uuid primary key default gen_random_uuid(),
  name text not null,
  role text not null,
  quote text not null,
  rating smallint not null default 5 check (rating between 1 and 5),
  project_label text not null default '',
  project_url text not null default '',
  review_date text not null default '',
  proof_type text not null default 'review' check (proof_type in ('review', 'tf', 'wa', 'web')),
  proof_images jsonb not null default '[]'::jsonb,
  sort_order integer not null default 0,
  active boolean not null default true,
  created_at timestamptz not null default now()
);

alter table public.dw_testimonials
  add column if not exists rating smallint not null default 5,
  add column if not exists project_label text not null default '',
  add column if not exists project_url text not null default '',
  add column if not exists review_date text not null default '',
  add column if not exists proof_type text not null default 'review',
  add column if not exists proof_images jsonb not null default '[]'::jsonb;

create unique index if not exists dw_testimonials_name_role_idx on public.dw_testimonials (name, role);

create table if not exists public.dw_inquiries (
  id uuid primary key default gen_random_uuid(),
  nama text not null,
  usaha text default '',
  paket text default '',
  pesan text not null,
  channel text not null default 'whatsapp' check (channel in ('whatsapp', 'email', 'web', 'paket')),
  page_url text default '',
  status text not null default 'baru' check (status in ('baru', 'dihubungi', 'diproses', 'selesai', 'arsip')),
  notes text default '',
  created_at timestamptz not null default now(),
  updated_at timestamptz not null default now()
);

alter table public.dw_profiles enable row level security;
alter table public.dw_packages enable row level security;
alter table public.dw_portfolio enable row level security;
alter table public.dw_testimonials enable row level security;
alter table public.dw_inquiries enable row level security;

drop policy if exists "dw_profiles_self_or_admin" on public.dw_profiles;
create policy "dw_profiles_self_or_admin" on public.dw_profiles
  for select using (id = auth.uid() or public.dw_role() = 'admin');

drop policy if exists "dw_packages_anon_read" on public.dw_packages;
create policy "dw_packages_anon_read" on public.dw_packages
  for select using (active = true or public.dw_role() = 'admin');

drop policy if exists "dw_packages_admin_all" on public.dw_packages;
create policy "dw_packages_admin_all" on public.dw_packages
  for all using (public.dw_role() = 'admin')
  with check (public.dw_role() = 'admin');

drop policy if exists "dw_portfolio_anon_read" on public.dw_portfolio;
create policy "dw_portfolio_anon_read" on public.dw_portfolio
  for select using (active = true or public.dw_role() = 'admin');

drop policy if exists "dw_portfolio_admin_all" on public.dw_portfolio;
create policy "dw_portfolio_admin_all" on public.dw_portfolio
  for all using (public.dw_role() = 'admin')
  with check (public.dw_role() = 'admin');

drop policy if exists "dw_testimonials_anon_read" on public.dw_testimonials;
create policy "dw_testimonials_anon_read" on public.dw_testimonials
  for select using (active = true or public.dw_role() = 'admin');

drop policy if exists "dw_testimonials_admin_all" on public.dw_testimonials;
create policy "dw_testimonials_admin_all" on public.dw_testimonials
  for all using (public.dw_role() = 'admin')
  with check (public.dw_role() = 'admin');

drop policy if exists "dw_inquiries_anon_insert" on public.dw_inquiries;
create policy "dw_inquiries_anon_insert" on public.dw_inquiries
  for insert with check (char_length(trim(nama)) >= 1 and char_length(trim(pesan)) >= 1);

drop policy if exists "dw_inquiries_admin_select" on public.dw_inquiries;
create policy "dw_inquiries_admin_select" on public.dw_inquiries
  for select using (public.dw_role() = 'admin');

drop policy if exists "dw_inquiries_admin_update" on public.dw_inquiries;
create policy "dw_inquiries_admin_update" on public.dw_inquiries
  for update using (public.dw_role() = 'admin')
  with check (public.dw_role() = 'admin');

drop policy if exists "dw_inquiries_admin_delete" on public.dw_inquiries;
create policy "dw_inquiries_admin_delete" on public.dw_inquiries
  for delete using (public.dw_role() = 'admin');

create or replace function public.dw_health()
returns json
language sql
stable
security definer
set search_path = public
as $FN2$
  select json_build_object(
    'ok', true,
    'packages', (select count(*) from public.dw_packages where active = true),
    'portfolio', (select count(*) from public.dw_portfolio where active = true),
    'testimonials', (select count(*) from public.dw_testimonials where active = true)
  )
$FN2$;

grant execute on function public.dw_health() to anon, authenticated;

drop policy if exists "dw_media_public_read" on storage.objects;
create policy "dw_media_public_read" on storage.objects
  for select using (bucket_id = 'dw-media');

drop policy if exists "dw_media_admin_insert" on storage.objects;
create policy "dw_media_admin_insert" on storage.objects
  for insert with check (bucket_id = 'dw-media' and public.dw_role() = 'admin');

drop policy if exists "dw_media_admin_update" on storage.objects;
create policy "dw_media_admin_update" on storage.objects
  for update using (bucket_id = 'dw-media' and public.dw_role() = 'admin');

drop policy if exists "dw_media_admin_delete" on storage.objects;
create policy "dw_media_admin_delete" on storage.objects
  for delete using (bucket_id = 'dw-media' and public.dw_role() = 'admin');

-- Blog Posts CMS & Storage Bucket (`blog-covers`)
create table if not exists public.dw_blog_posts (
  id uuid primary key default gen_random_uuid(),
  slug text unique not null,
  title text not null,
  category text not null check (category in ('Website UMKM', 'SEO & GEO', 'Toko Online', 'Strategi Bisnis', 'Panduan Teknis')),
  excerpt text not null default '',
  cover_url text not null default '',
  cover_alt text not null default '',
  reading_time text not null default '5 menit baca',
  key_takeaways jsonb not null default '[]'::jsonb,
  content_html text not null default '',
  faqs jsonb not null default '[]'::jsonb,
  status text not null default 'draft' check (status in ('published', 'draft')),
  published_at date not null default current_date,
  updated_at timestamptz not null default now(),
  author text not null default 'Tim Dunia Website',
  photo_credit text not null default '',
  cta jsonb
);

create index if not exists dw_blog_posts_status_pub_idx
  on public.dw_blog_posts (status, published_at desc, updated_at desc);

create or replace function public.dw_touch_updated_at()
returns trigger
language plpgsql
set search_path = public
as $FN3$
begin
  new.updated_at := now();
  return new;
end;
$FN3$;

drop trigger if exists dw_blog_posts_set_updated_at on public.dw_blog_posts;
create trigger dw_blog_posts_set_updated_at
  before update on public.dw_blog_posts
  for each row execute function public.dw_touch_updated_at();

alter table public.dw_blog_posts enable row level security;

grant usage on schema public to anon, authenticated;
grant select on public.dw_blog_posts to anon;
grant select, insert, update, delete on public.dw_blog_posts to authenticated;

drop policy if exists "dw_blog_posts_anon_read" on public.dw_blog_posts;
create policy "dw_blog_posts_anon_read" on public.dw_blog_posts
  for select to anon
  using (status = 'published');

drop policy if exists "dw_blog_posts_auth_select" on public.dw_blog_posts;
create policy "dw_blog_posts_auth_select" on public.dw_blog_posts
  for select to authenticated
  using (status = 'published' or ((select auth.uid()) is not null and coalesce(public.dw_role(), 'staff') in ('admin', 'staff')));

drop policy if exists "dw_blog_posts_auth_insert" on public.dw_blog_posts;
create policy "dw_blog_posts_auth_insert" on public.dw_blog_posts
  for insert to authenticated
  with check ((select auth.uid()) is not null and coalesce(public.dw_role(), 'staff') in ('admin', 'staff'));

drop policy if exists "dw_blog_posts_auth_update" on public.dw_blog_posts;
create policy "dw_blog_posts_auth_update" on public.dw_blog_posts
  for update to authenticated
  using ((select auth.uid()) is not null and coalesce(public.dw_role(), 'staff') in ('admin', 'staff'))
  with check ((select auth.uid()) is not null and coalesce(public.dw_role(), 'staff') in ('admin', 'staff'));

drop policy if exists "dw_blog_posts_auth_delete" on public.dw_blog_posts;
create policy "dw_blog_posts_auth_delete" on public.dw_blog_posts
  for delete to authenticated
  using ((select auth.uid()) is not null and coalesce(public.dw_role(), 'staff') in ('admin', 'staff'));

insert into storage.buckets (id, name, public, file_size_limit, allowed_mime_types)
values ('blog-covers', 'blog-covers', true, 5242880, array['image/webp', 'image/jpeg', 'image/png'])
on conflict (id) do update
  set public = true,
      file_size_limit = 5242880,
      allowed_mime_types = array['image/webp', 'image/jpeg', 'image/png'];

drop policy if exists "blog_covers_public_read" on storage.objects;
create policy "blog_covers_public_read" on storage.objects
  for select to anon, authenticated
  using (bucket_id = 'blog-covers');

drop policy if exists "blog_covers_auth_insert" on storage.objects;
create policy "blog_covers_auth_insert" on storage.objects
  for insert to authenticated
  with check (bucket_id = 'blog-covers' and (select auth.uid()) is not null and coalesce(public.dw_role(), 'staff') in ('admin', 'staff'));

drop policy if exists "blog_covers_auth_update" on storage.objects;
create policy "blog_covers_auth_update" on storage.objects
  for update to authenticated
  using (bucket_id = 'blog-covers' and (select auth.uid()) is not null and coalesce(public.dw_role(), 'staff') in ('admin', 'staff'))
  with check (bucket_id = 'blog-covers' and (select auth.uid()) is not null and coalesce(public.dw_role(), 'staff') in ('admin', 'staff'));

drop policy if exists "blog_covers_auth_delete" on storage.objects;
create policy "blog_covers_auth_delete" on storage.objects
  for delete to authenticated
  using (bucket_id = 'blog-covers' and (select auth.uid()) is not null and coalesce(public.dw_role(), 'staff') in ('admin', 'staff'));
