import os
from contextlib import contextmanager

import pymysql
from flask import g
from pymysql.cursors import DictCursor


def connection():
    if "db" not in g:
        g.db = pymysql.connect(
            host=os.getenv("DB_HOST", "127.0.0.1"),
            port=int(os.getenv("DB_PORT", "3306")),
            user=os.getenv("DB_USER", "root"),
            password=os.getenv("DB_PASSWORD", ""),
            database=os.getenv("DB_NAME", "db_perpustakaan"),
            charset="utf8mb4", cursorclass=DictCursor, autocommit=True,
        )
    return g.db


def close_db(_error):
    db = g.pop("db", None)
    if db is not None:
        db.close()


def rows(sql, params=()):
    with connection().cursor() as cur:
        cur.execute(sql, params)
        return cur.fetchall()


def execute(sql, params=()):
    with connection().cursor() as cur:
        return cur.execute(sql, params)


@contextmanager
def transaction():
    db = connection()
    db.begin()
    try:
        yield
        db.commit()
    except Exception:
        db.rollback()
        raise
