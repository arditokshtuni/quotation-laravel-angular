export interface LoginRequest {
  email: string;
  password: string;
}

export interface LoginResponse {
  message?: string;
  data?: LoginData;
  [key: string]: unknown;
}

export interface LoginData {
  access_token: string;
  token_type?: string;
  user?: AuthUser;
}

export interface AuthUser {
  id?: number | string;
  name?: string;
  email?: string;
  is_superadmin?: number | boolean;
  created_at?: string;
  [key: string]: unknown;
}
