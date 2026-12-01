import { randomUUID } from "node:crypto";
import { mkdir, unlink, writeFile } from "node:fs/promises";
import path from "node:path";
import { env } from "../config/env.js";
import { ApiError } from "../utils/errors.js";

export interface StoredObject {
  provider: "local";
  objectKey: string;
  url: string;
}

export interface StoragePutInput {
  buffer: Buffer;
  mimeType: string;
  extension: string;
  originalName: string;
  visibility: "PUBLIC" | "PRIVATE";
  kind: "IMAGE" | "DOCUMENT";
}

export interface StorageProvider {
  put(input: StoragePutInput): Promise<StoredObject>;
  delete(object: StoredObject): Promise<void>;
  publicUrl(object: StoredObject): Promise<string>;
  signedUrl(object: StoredObject, expiresInSeconds: number): Promise<string>;
  localPath(object: StoredObject): string | null;
}

const STORAGE_ROOT = env.STORAGE_LOCAL_ROOT
  ? path.resolve(env.STORAGE_LOCAL_ROOT)
  : path.resolve(process.cwd(), "..");

class LocalStorageProvider implements StorageProvider {
  async put(input: StoragePutInput): Promise<StoredObject> {
    const directory = input.kind === "IMAGE" ? "uploads/images" : "uploads/documents";
    const absoluteDirectory = path.join(STORAGE_ROOT, directory);
    await mkdir(absoluteDirectory, { recursive: true });
    const storedName = `${randomUUID()}.${input.extension}`;
    const objectKey = path.posix.join(directory, storedName);
    const absolutePath = path.join(STORAGE_ROOT, objectKey);
    await writeFile(absolutePath, input.buffer, { flag: "wx", mode: 0o640 });
    return { provider: "local", objectKey, url: "" };
  }
  async delete(object: StoredObject): Promise<void> {
    if (object.provider !== "local") return;
    const absolute = path.resolve(STORAGE_ROOT, object.objectKey);
    const uploadsRoot = path.join(STORAGE_ROOT, "uploads") + path.sep;
    if (!absolute.startsWith(uploadsRoot)) throw new ApiError(400, "Invalid media path.", undefined, "INVALID_MEDIA_PATH");
    await unlink(absolute).catch(() => undefined);
  }
  async publicUrl(object: StoredObject): Promise<string> {
    return object.url;
  }
  async signedUrl(object: StoredObject, _expiresInSeconds: number): Promise<string> {
    return object.url;
  }
  localPath(object: StoredObject): string | null {
    if (object.provider !== "local") return null;
    const absolute = path.resolve(STORAGE_ROOT, object.objectKey);
    const uploadsRoot = path.join(STORAGE_ROOT, "uploads") + path.sep;
    if (!absolute.startsWith(uploadsRoot)) throw new ApiError(400, "Invalid media path.", undefined, "INVALID_MEDIA_PATH");
    return absolute;
  }
}

let cached: StorageProvider | null = null;
export function getStorage(): StorageProvider {
  if (cached) return cached;
  cached = new LocalStorageProvider();
  return cached;
}

export function storageRoot(): string { return STORAGE_ROOT; }