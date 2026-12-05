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
  sort_order integer not null default 0,
  active boolean not null default true,
  created_at timestamptz not null default now()
);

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
