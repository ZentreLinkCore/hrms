export interface DatabaseInfo {
  name: string;
  driver: string;
  connection: string;
}

export interface DatabaseCounts {
  total_migrations: number;
  applied_migrations: number;
  pending_migrations: number;
  seeders_count: number;
}

export interface MigrationItem {
  id: number;
  name: string;
  path: string;
  status: 'pending' | 'applied';
  batch?: number;
}

export interface SeederItem {
  name: string;
  class: string;
  path: string;
}

export interface DatabaseSummaryPayload {
  database: DatabaseInfo;
  counts: DatabaseCounts;
  migrations: MigrationItem[];
  seeders: SeederItem[];
}

export interface ArtisanActionResponse {
  success: boolean;
  message?: string;
  data: {
    output: string;
  };
}
