drop table if exists user;

create table user(
  id varchar(60),
  nombre varchar(30),
  email varchar(255),
  passwd varchar(255),
  direccion varchar(50),
  telefono varchar(9),
  type enum ('admin','normal')
);

alter table user add constraint pk_user primary key (id);
alter table user add constraint uk_user_nombre unique (nombre);
alter table user add constraint uk_user_email unique (email);