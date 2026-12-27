// MySQL connection + tables. Without DB_NAME the site still runs (pages + lead emails); the admin then says so.
import mysql from 'mysql2/promise'

let pool = null
export const hasDb = () => !!pool

export async function initDb() {
  const { DB_HOST = 'localhost', DB_PORT = '3306', DB_NAME, DB_USER, DB_PASS } = process.env
  if (!DB_NAME || !DB_USER) { console.warn('[db] DB_NAME / DB_USER not set: leads are emailed only, admin disabled'); return false }
  pool = mysql.createPool({
    host: DB_HOST, port: +DB_PORT, user: DB_USER, password: DB_PASS, database: DB_NAME,
    connectionLimit: 5, timezone: 'Z', charset: 'utf8mb4', dateStrings: false,
  })
  try {
    for (const sql of TABLES) await pool.query(sql)
    for (const sql of UPGRADES) await pool.query(sql).catch(() => {}) // columns added in later versions
    console.log('[db] connected, tables ready')
    return true
  } catch (e) {
    console.error('[db] could not connect:', e.message)
    await pool.end().catch(() => {})
    pool = null
    return false
  }
}

export async function q(sql, params = []) {
  if (!pool) throw Object.assign(new Error('Database is not configured'), { status: 503 })
  const [rows] = await pool.query(sql, params)
  return rows
}

const TABLES = [
  `CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) NOT NULL UNIQUE,
    pass_hash VARCHAR(100) NOT NULL,
    last_login DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4`,
  `CREATE TABLE IF NOT EXISTS leads (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    name VARCHAR(80) NOT NULL, company VARCHAR(120) NOT NULL, phone VARCHAR(20) NOT NULL, email VARCHAR(160) NOT NULL,
    service VARCHAR(40) NOT NULL, budget VARCHAR(40) NOT NULL, start_time VARCHAR(40) NOT NULL,
    landing_page VARCHAR(200) NOT NULL DEFAULT '', first_landing VARCHAR(200) NOT NULL DEFAULT '', page_url VARCHAR(500) NOT NULL DEFAULT '',
    referrer VARCHAR(500) NOT NULL DEFAULT '', source VARCHAR(120) NOT NULL DEFAULT '',
    gclid VARCHAR(300) NOT NULL DEFAULT '', gbraid VARCHAR(300) NOT NULL DEFAULT '', wbraid VARCHAR(300) NOT NULL DEFAULT '',
    utm_source VARCHAR(200) NOT NULL DEFAULT '', utm_medium VARCHAR(200) NOT NULL DEFAULT '', utm_campaign VARCHAR(200) NOT NULL DEFAULT '',
    utm_term VARCHAR(200) NOT NULL DEFAULT '', utm_content VARCHAR(200) NOT NULL DEFAULT '',
    visit_id CHAR(22) NOT NULL DEFAULT '', ip VARCHAR(45) NOT NULL DEFAULT '', user_agent VARCHAR(300) NOT NULL DEFAULT '',
    email_sent TINYINT(1) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'new', notes TEXT NULL,
    INDEX (created_at), INDEX (status)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4`,
  `CREATE TABLE IF NOT EXISTS visits (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vid CHAR(22) NOT NULL UNIQUE, visitor CHAR(22) NOT NULL, new_visitor TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    path VARCHAR(200) NOT NULL, referrer VARCHAR(500) NOT NULL DEFAULT '', source VARCHAR(120) NOT NULL DEFAULT '',
    medium VARCHAR(120) NOT NULL DEFAULT '', campaign VARCHAR(200) NOT NULL DEFAULT '', paid TINYINT(1) NOT NULL DEFAULT 0,
    device VARCHAR(10) NOT NULL DEFAULT '', screen_w SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    duration_s INT UNSIGNED NOT NULL DEFAULT 0, scroll_pct TINYINT UNSIGNED NOT NULL DEFAULT 0, lead TINYINT(1) NOT NULL DEFAULT 0,
    INDEX (created_at), INDEX (visitor)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4`,
  `CREATE TABLE IF NOT EXISTS clicks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vid CHAR(22) NOT NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    type VARCHAR(30) NOT NULL, loc VARCHAR(60) NOT NULL DEFAULT '', label VARCHAR(200) NOT NULL DEFAULT '', path VARCHAR(200) NOT NULL DEFAULT '',
    INDEX (created_at), INDEX (vid)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4`,
  `CREATE TABLE IF NOT EXISTS portfolio (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    domain VARCHAR(120) NOT NULL UNIQUE, name VARCHAR(120) NOT NULL, url VARCHAR(300) NOT NULL,
    category VARCHAR(60) NOT NULL, industry VARCHAR(60) NOT NULL, type VARCHAR(20) NOT NULL DEFAULT 'website',
    platform VARCHAR(40) NOT NULL DEFAULT 'WordPress', site_type VARCHAR(40) NOT NULL DEFAULT 'Corporate',
    description VARCHAR(300) NOT NULL DEFAULT '', screenshot VARCHAR(300) NOT NULL DEFAULT '',
    featured TINYINT(1) NOT NULL DEFAULT 0, visible TINYINT(1) NOT NULL DEFAULT 1, verified TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 100, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4`,
]
const UPGRADES = []
