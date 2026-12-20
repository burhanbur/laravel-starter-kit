//////////////////////////////////////////////////////////////
// USERS, ACCESS CONTROL, AND API ACCESS
//////////////////////////////////////////////////////////////

table users {
  id uuid [pk]
  name varchar
  username varchar [unique]
  email varchar [unique]
  phone varchar
  password varchar
  email_verified_at timestamp
  is_active boolean [default: true]
  created_by uuid [ref: > users.id, null]
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_by uuid [ref: > users.id, null]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]
  deleted_by uuid [ref: > users.id, null]
  deleted_at timestamp
}

table roles {
  id uuid [pk]
  code varchar [unique]
  name varchar
  created_by uuid [ref: > users.id, null]
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_by uuid [ref: > users.id, null]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]
  deleted_by uuid [ref: > users.id, null]
  deleted_at timestamp
}

table routes {
  id uuid [pk]
  name varchar [unique, note: 'Laravel route name']
  method varchar
  module varchar [note: 'Route group or application module']
  description text
  created_by uuid [ref: > users.id, null]
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_by uuid [ref: > users.id, null]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]
  deleted_by uuid [ref: > users.id, null]
  deleted_at timestamp
}

table menu_types {
  id bigint [pk, increment]
  name varchar
  created_by uuid [ref: > users.id, null]
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_by uuid [ref: > users.id, null]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]
}

table menus {
  id uuid [pk]
  name varchar
  icon varchar
  deleted_by uuid [ref: > users.id, null]
  deleted_at timestamp
  created_by uuid [ref: > users.id, null]
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_by uuid [ref: > users.id, null]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]
}

table role_menus {
  id uuid [pk]
  parent_id uuid [ref: > role_menus.id, null]
  role_id uuid [ref: > roles.id]
  menu_id uuid [ref: > menus.id]
  route_id uuid [ref: > routes.id, null]
  menu_type_id bigint [ref: > menu_types.id, default: 1, note: "1=Sidebar, 2=Topbar, 3=Other"]
  sequence smallint [default: 0]
  is_active boolean [default: true]
  created_by uuid [ref: > users.id, null]
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_by uuid [ref: > users.id, null]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]
}

table user_roles {
  role_id uuid [pk, ref: > roles.id]
  user_id uuid [pk, ref: > users.id]
  created_by uuid [ref: > users.id, null]
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]
}

table role_permissions {
  route_id uuid [pk, ref: > routes.id]
  role_id uuid [pk, ref: > roles.id]
  created_by uuid [ref: > users.id, null]
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]
}

table user_activities {
  id uuid [pk]
  user_id uuid [ref: > users.id, null]
  action varchar
  module varchar
  description text
  ip_address varchar
  user_agent text
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]

  indexes {
    (user_id, created_at)
    (module, created_at)
  }
}

table api_keys {
  id uuid [pk]
  name varchar
  key_prefix varchar [note: 'Non-secret prefix for identifying the key']
  key_hash varchar(64) [unique, note: 'SHA-256 hash of the API key; raw key is shown only once']
  description text
  application varchar
  ip_whitelist json
  permissions json
  is_active boolean [default: true]
  rate_limit int [default: 60]
  last_used_at timestamp
  expires_at timestamp
  created_by uuid [ref: > users.id, null]
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_by uuid [ref: > users.id, null]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]
  deleted_by uuid [ref: > users.id, null]
  deleted_at timestamp

  indexes {
    (key_prefix)
    (is_active)
    (expires_at)
  }
}

table settings {
  id uuid [pk]
  key varchar [unique]
  value text
  group varchar [default: 'general']
  type varchar [default: 'text']
  label varchar
  description text
  created_by uuid [ref: > users.id, null]
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_by uuid [ref: > users.id, null]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]

  indexes {
    (group)
  }
}

table notifications {
  id uuid [pk]
  type varchar
  notifiable_type varchar
  notifiable_id uuid
  data text
  read_at timestamp
  created_at timestamp [default: `CURRENT_TIMESTAMP()`]
  updated_at timestamp [default: `CURRENT_TIMESTAMP()`]

  indexes {
    (notifiable_type, notifiable_id)
  }
}