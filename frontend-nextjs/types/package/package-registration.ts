/** Minimal package shape from API relation */
export interface PackageRegistrationPackage {
  id: number;
  name: string;
  max_users?: number | null;
  max_campaigns?: number | null;
}

/** Minimal user shape from API relation */
export interface PackageRegistrationUser {
  id: number;
  name?: string;
  email?: string;
}

export interface PackageRegistration {
  id: number;
  package_id: number;
  user_id: number | null;
  status: boolean | number;
  /** monthly | yearly */
  billing_period?: string;
  /** Tanggal mulai aktif (diisi saat payment disetujui) */
  active_from?: string | null;
  /** Tanggal akhir aktif (diisi saat payment disetujui) */
  active_until?: string | null;
  used_users: number;
  used_campaigns: number;
  package?: PackageRegistrationPackage | null;
  user?: PackageRegistrationUser | null;
  created_at?: string;
  updated_at?: string;
}

export interface PackageRegistrationListResponse {
  data: PackageRegistration[];
  last_page: number;
  current_page: number;
  total: number;
  per_page: number;
}

export type PackageRegistrationStorePayload = Pick<
  PackageRegistration,
  "package_id" | "user_id" | "status"
>;
